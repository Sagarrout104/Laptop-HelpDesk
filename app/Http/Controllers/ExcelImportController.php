<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\OcacLaptopImport;
use App\Exports\LaptopsExport;
use Maatwebsite\Excel\Facades\Excel;

class ExcelImportController extends Controller
{
    public function create()
    {
        return view('imports.laptops');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {

            $import = new OcacLaptopImport(auth()->id());

            Excel::import(
                $import,
                $request->file('file')
            );

            return back()->with([
                'success' => 'OCAC import completed.',
                'imported' => $import->successCount,
                'failed' => $import->failedCount,
                'rowErrors' => $import->rowErrors,
            ]);
        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Import failed: ' . $e->getMessage()
            );
        }
    }

    public function export(Request $request)
    {
        return Excel::download(
            new LaptopsExport(
                $request->only([
                    'district_id',
                    'block_id',
                    'laptop_code',
                ])
            ),
            'laptops-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
