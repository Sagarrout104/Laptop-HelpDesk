<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Laptop;
use App\Models\LaptopAssignment;
use App\Models\District;
use App\Models\Block;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;

class OcacLaptopImport implements ToCollection, WithHeadingRow
{
    public int $successCount = 0;
    public int $failedCount = 0;

    public array $rowErrors = [];

    protected int $adminId;

    public function __construct(int $adminId)
    {
        $this->adminId = $adminId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            $data = $this->normalizeRow($row->toArray());

            // Excel first row contains headings.
            // First data row is Excel row 2.
            $rowNumber = $index + 2;

            try {

                DB::transaction(function () use ($data) {

                    /*
                    |--------------------------------------------------------------------------
                    | 1. Read Excel data
                    |--------------------------------------------------------------------------
                    */

                    $serialValue =
                        $data['productserailno']
                        ?? $data['productserialno']
                        ?? '';

                    $serials = $this->extractSerialNumbers(
                        $serialValue
                    );

                    $quantity = (int) ($data['qty'] ?? 0);

                    if (empty($serials)) {
                        throw new \Exception(
                            'Product Serail No is required.'
                        );
                    }

                    if ($quantity <= 0) {
                        throw new \Exception(
                            'Invalid laptop quantity.'
                        );
                    }

                    if ($quantity !== count($serials)) {
                        throw new \Exception(
                            "Quantity mismatch. Expected {$quantity}, Found "
                                . count($serials)
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 2. Read recipient details
                    |--------------------------------------------------------------------------
                    */

                    $name = trim(
                        $data['nameofthesigningauthority'] ?? ''
                    );

                    $designation = trim(
                        $data['designation'] ?? ''
                    );

                    $district = strtoupper(
                        trim($data['distname'] ?? '')
                    );

                    $location = trim(
                        $data['laptopdeliverylocation'] ?? ''
                    );

                    if (!$name || !$district || !$location) {
                        throw new \Exception(
                            'Signing Authority, District and Delivery Location are required.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 3. Generate recipient identification key
                    |--------------------------------------------------------------------------
                    */

                    $recipientKey = hash(
                        'sha256',
                        $district . '|' .
                            strtolower($location) . '|' .
                            strtolower($name)
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | 4. Find or create user
                    |--------------------------------------------------------------------------
                    */

                    $userRole = \Spatie\Permission\Models\Role::where('name', 'User')
                        ->where('guard_name', 'web')->first();
                    if (!$userRole) {
                        throw new \Exception('The User role is missing. Run php artisan db:seed before importing.');
                    }

                    $user = User::where('recipient_key', $recipientKey)->first();

                    // Username is intentionally the exact signing-authority name.
                    // Reuse an existing account with that username rather than violating
                    // the unique users.username index when a recipient appears in another row.
                    if (!$user) {
                        $user = User::where('username', $name)->first();
                    }

                    if (!$user) {
                        if (strlen($name) > 100) {
                            throw new \Exception('Signing Authority name exceeds the 100-character username limit.');
                        }

                        $user = User::create([
                            'name' => $name,
                            'username' => $name,
                            'designation' => $designation ?: null,
                            'recipient_key' => $recipientKey,
                            'password' => Hash::make("Password123"), // Default password for new users
                            'is_active' => true,
                        ]);
                    } elseif (!$user->recipient_key) {
                        $user->forceFill(['recipient_key' => $recipientKey])->save();
                    }

                    if (!$user->roles()->exists()) {
                        $user->assignRole($userRole);
                    }

                    // The base schema requires every laptop to belong to a block.
                    // The OCAC sheet has district + delivery location, not block,
                    // so create/reuse a delivery-location block under its district.
                    $districtModel = District::firstOrCreate(
                        ['name' => $district],
                        ['district_code' => strtoupper(substr(preg_replace('/[^A-Z0-9]+/i', '-', $district), 0, 24)) . '-' . strtoupper(substr(sha1($district), 0, 5))]
                    );

                    $blockName = substr($location, 0, 150);
                    $block = Block::where('district_id', $districtModel->id)
                        ->where('name', $blockName)->first();
                    if (!$block) {
                        $blockCodeBase = 'OCAC-' . strtoupper(substr(sha1($district . '|' . $location), 0, 20));
                        $block = Block::create([
                            'district_id' => $districtModel->id,
                            'name' => $blockName,
                            'block_code' => $blockCodeBase,
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 5. Create laptop records
                    |--------------------------------------------------------------------------
                    */

                    foreach ($serials as $serial) {

                        $serial = strtoupper(trim($serial));

                        if (
                            Laptop::where(
                                'serial_number',
                                $serial
                            )->exists()
                        ) {
                            throw new \Exception(
                                "Laptop serial number already exists: {$serial}"
                            );
                        }

                        $laptopCode = 'LAP-' . $serial;

                        if (
                            Laptop::where(
                                'laptop_code',
                                $laptopCode
                            )->exists()
                        ) {
                            throw new \Exception(
                                "Laptop ID already exists: {$laptopCode}"
                            );
                        }

                        $laptop = Laptop::create([

                            'laptop_code' => $laptopCode,

                            'laptop_name' => 'OCAC Laptop',

                            'model' =>
                            $data['laptopmakemodel'] ?? null,

                            'serial_number' => $serial,

                            'district_name' => $district,

                            'delivery_location' => $location,

                            'block_id' => $block->id,

                            'asset_status' => 'Active',

                            'created_by' => $this->adminId,

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | 6. Create laptop assignment
                        |--------------------------------------------------------------------------
                        */

                        LaptopAssignment::create([

                            'laptop_id' => $laptop->id,

                            'user_id' => $user->id,

                            'assigned_at' => now(),

                            'assigned_by' => $this->adminId,

                            'excel_sl_no' =>
                            $data['slno'] ?? null,

                            'delivery_challan_no' =>
                            $data['deliverychallanno'] ?? null,

                            'consign_address' =>
                            $data['consignaddress'] ?? null,

                            'delivery_location' => $location,

                            'installation_date' =>
                            $this->parseExcelDate(
                                $data['deliverycuminstallationdate'] ?? null
                            ),

                            'acceptance_date' =>
                            $this->parseExcelDate(
                                $data['customeracceptancedate'] ?? null
                            ),

                            'seal' =>
                            $data['seal'] ?? null,

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | 7. Update primary laptop ID in users table
                        |--------------------------------------------------------------------------
                        */

                        $user->forceFill([
                            'laptop_id' => $laptop->id,
                        ])->save();
                    }
                });

                // Row transaction completed successfully.
                $this->successCount++;
            } catch (\Throwable $e) {

                $this->failedCount++;

                $error = [
                    'row' => $rowNumber,
                    'serial_number' =>
                    $data['productserailno']
                        ?? $data['productserialno']
                        ?? null,
                    'message' => $e->getMessage(),
                ];

                $this->rowErrors[] = $error;

                Log::error('OCAC Laptop Import Failed', [
                    'row' => $rowNumber,
                    'data' => $data,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Normalize heading keys independently of Laravel Excel's heading formatter.
     *
     * For example, "Dist.Name" becomes "distname", while
     * "Laptop Delivery Location" becomes "laptopdeliverylocation".
     */
    private function normalizeRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $normalizedKey = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $key));
            $normalized[$normalizedKey] = $value;
        }

        return $normalized;
    }

    /*
    |--------------------------------------------------------------------------
    | Extract serial numbers
    |--------------------------------------------------------------------------
    */

    private function extractSerialNumbers($value): array
    {
        if (empty($value)) {
            return [];
        }

        $value = str_ireplace(
            ['<br>', '<br/>', '<br />'],
            "\n",
            (string) $value
        );

        $serials = preg_split(
            '/[\s,;]+/',
            trim($value)
        );

        return array_values(array_unique(
            array_filter(
                array_map(
                    fn($serial) => strtoupper(trim($serial)),
                    $serials
                )
            )
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Parse Excel dates
    |--------------------------------------------------------------------------
    */

    private function parseExcelDate($value): ?string
    {
        if (
            $value === null ||
            (is_string($value) && trim($value) === '')
        ) {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject($value)
                ->format('Y-m-d');
        }

        try {
            $dateValue = trim((string) $value);

            foreach (['d.m.Y', 'd/m/Y', 'd-m-Y', 'Y-m-d'] as $format) {
                try {
                    $date = Carbon::createFromFormat('!' . $format, $dateValue);
                    if ($date && $date->format($format) === $dateValue) {
                        return $date->format('Y-m-d');
                    }
                } catch (\Throwable $ignored) {
                    // Try the next supported format.
                }
            }

            return Carbon::parse($dateValue)->format('Y-m-d');
        } catch (\Throwable $e) {
            throw new \Exception(
                "Invalid Excel date: {$value}"
            );
        }
    }
}
