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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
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

    /**
     * Import Excel rows.
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {

            $data = $this->normalizeRow($row->toArray());

            // Excel heading is row 1, first data row is row 2.
            $rowNumber = $index + 2;

            try {

                DB::transaction(function () use ($data) {

                    /*
                    |--------------------------------------------------------------------------
                    | 1. Read Excel data
                    |--------------------------------------------------------------------------
                    */

                    $serialValue = $data['productserailno']
                        ?? $data['productserialno']
                        ?? '';

                    $serials = $this->extractSerialNumbers($serialValue);

                    $quantity = (int) ($data['qty'] ?? 0);

                    if (empty($serials)) {
                        throw new \Exception(
                            'Product Serial No is required.'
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
                        (string) ($data['nameofthesigningauthority'] ?? '')
                    );

                    $designation = trim(
                        (string) ($data['designation'] ?? '')
                    );

                    $district = strtoupper(
                        trim((string) ($data['distname'] ?? ''))
                    );

                    $location = trim(
                        (string) ($data['laptopdeliverylocation'] ?? '')
                    );

                    if ($name === '' || $district === '' || $location === '') {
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
                        $district . '|'
                            . strtolower($location) . '|'
                            . strtolower($name)
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | 4. Find or create user
                    |--------------------------------------------------------------------------
                    */

                    $userRole = \Spatie\Permission\Models\Role::where(
                        'name',
                        'User'
                    )
                        ->where('guard_name', 'web')
                        ->first();

                    if (!$userRole) {
                        throw new \Exception(
                            'The User role is missing. Run php artisan db:seed before importing.'
                        );
                    }

                    // First find user using recipient key.
                    $user = User::where(
                        'recipient_key',
                        $recipientKey
                    )->first();

                    // Support accounts created by the previous import code.
                    // Their old username was the full name.
                    if (!$user) {
                        $user = User::where('username', $name)
                            ->whereNull('recipient_key')
                            ->first();
                    }

                    if (!$user) {

                        // Generate unique lowercase username.
                        $username = $this->generateUsername($name);

                        $user = User::create([
                            'name' => $name,
                            'username' => $username,
                            'designation' => $designation ?: null,
                            'recipient_key' => $recipientKey,
                            'password' => Hash::make('Password123'),
                            'is_active' => true,
                        ]);
                    } else {

                        // Update legacy account username to generated format.
                        if ($user->username === $name) {

                            $user->forceFill([
                                'username' => $this->generateUsername(
                                    $name,
                                    $user->id
                                ),
                            ])->save();
                        }

                        // Update recipient key if missing.
                        if (!$user->recipient_key) {
                            $user->forceFill([
                                'recipient_key' => $recipientKey,
                            ])->save();
                        }
                    }

                    // Assign User role if not already assigned.
                    if (!$user->roles()->exists()) {
                        $user->assignRole($userRole);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 5. Create or reuse district
                    |--------------------------------------------------------------------------
                    */

                    $districtModel = District::firstOrCreate(
                        [
                            'name' => $district,
                        ],
                        [
                            'district_code' =>
                            strtoupper(
                                substr(
                                    preg_replace(
                                        '/[^A-Z0-9]+/i',
                                        '-',
                                        $district
                                    ),
                                    0,
                                    24
                                )
                            )
                                . '-'
                                . strtoupper(substr(sha1($district), 0, 5)),
                        ]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | 6. Create or reuse delivery location block
                    |--------------------------------------------------------------------------
                    */

                    $blockName = substr($location, 0, 150);

                    $block = Block::where(
                        'district_id',
                        $districtModel->id
                    )
                        ->where('name', $blockName)
                        ->first();

                    if (!$block) {

                        $blockCode = 'OCAC-'
                            . strtoupper(
                                substr(
                                    sha1($district . '|' . $location),
                                    0,
                                    20
                                )
                            );

                        $block = Block::create([
                            'district_id' => $districtModel->id,
                            'name' => $blockName,
                            'block_code' => $blockCode,
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 7. Create laptop records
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

                            'model' => $data['laptopmakemodel'] ?? null,

                            'serial_number' => $serial,

                            'district_name' => $district,

                            'delivery_location' => $location,

                            'block_id' => $block->id,

                            'asset_status' => 'Active',

                            'created_by' => $this->adminId,

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | 8. Create laptop assignment
                        |--------------------------------------------------------------------------
                        */

                        LaptopAssignment::create([

                            'laptop_id' => $laptop->id,

                            'user_id' => $user->id,

                            'assigned_at' => now(),

                            'assigned_by' => $this->adminId,

                            'excel_sl_no' => $data['slno'] ?? null,

                            'delivery_challan_no' =>
                            $data['deliverychallanno'] ?? null,

                            'consign_address' =>
                            $data['consignaddress'] ?? null,

                            'delivery_location' => $location,

                            'installation_date' => $this->parseExcelDate(
                                $data['deliverycuminstallationdate'] ?? null
                            ),

                            'acceptance_date' => $this->parseExcelDate(
                                $data['customeracceptancedate'] ?? null
                            ),

                            'seal' => $data['seal'] ?? null,

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | 9. Update primary laptop ID in users table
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

    /*
    |--------------------------------------------------------------------------
    | Generate unique username
    |--------------------------------------------------------------------------
    |
    | Sagar Rout       => sagarrout
    | Rahul Kumar      => rahulkumar
    | Amit Kumar Das   => amitkumardas
    |
    */

    private function generateUsername(
        string $name,
        ?int $ignoreUserId = null
    ): string {

        // Convert accented characters to ASCII.
        $asciiName = Str::ascii($name);

        // Remove spaces and special characters.
        $baseUsername = strtolower(
            preg_replace('/[^a-zA-Z0-9]/', '', $asciiName)
        );

        if ($baseUsername === '') {
            throw new \Exception(
                'Unable to generate username from signing authority name.'
            );
        }

        // Keep room for numeric suffix within 100 characters.
        $baseUsername = substr($baseUsername, 0, 90);

        $username = $baseUsername;
        $counter = 1;

        while (true) {

            $query = User::where('username', $username);

            if ($ignoreUserId !== null) {
                $query->where('id', '!=', $ignoreUserId);
            }

            if (!$query->exists()) {
                break;
            }

            $counter++;

            $username = $baseUsername . $counter;
        }

        return $username;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Excel heading keys
    |--------------------------------------------------------------------------
    |
    | Dist.Name                  => distname
    | Laptop Delivery Location  => laptopdeliverylocation
    |
    */

    private function normalizeRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {

            $normalizedKey = strtolower(
                preg_replace('/[^a-z0-9]/i', '', (string) $key)
            );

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

            foreach (
                ['d.m.Y', 'd/m/Y', 'd-m-Y', 'Y-m-d'] as $format
            ) {

                try {

                    $date = Carbon::createFromFormat(
                        '!' . $format,
                        $dateValue
                    );

                    if (
                        $date &&
                        $date->format($format) === $dateValue
                    ) {
                        return $date->format('Y-m-d');
                    }
                } catch (\Throwable $ignored) {
                    // Try next date format.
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
