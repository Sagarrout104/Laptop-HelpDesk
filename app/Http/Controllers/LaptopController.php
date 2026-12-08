<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Block;
use App\Models\LaptopAssignment;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::with([
            'block.district',
            'activeAssignment.user'
        ]);

        // District filter
        $query->when($request->filled('district_id'), function ($q) use ($request) {
            $q->whereHas('block', function ($blockQuery) use ($request) {
                $blockQuery->where('district_id', $request->district_id);
            });
        });

        // Block filter
        $query->when($request->filled('block_id'), function ($q) use ($request) {
            $q->where('block_id', $request->block_id);
        });

        // Laptop code filter
        $query->when($request->filled('laptop_code'), function ($q) use ($request) {
            $q->where('laptop_code', 'LIKE', '%' . trim($request->laptop_code) . '%');
        });

        // Get ALL matching laptops for client-side DataTables
        $laptops = $query->latest('id')->get();

        // Filter dropdown data
        $blocks = Block::with('district')
            ->orderBy('name')
            ->get();

        $districts = \App\Models\District::orderBy('name')
            ->get();

        return view('laptops.index', compact(
            'laptops',
            'blocks',
            'districts'
        ));
    }

    // public function index(Request $request)
    // {
    //     $query = Laptop::with([
    //         'block.district',
    //         'activeAssignment.user'
    //     ]);

    //     // District filter
    //     $query->when($request->filled('district_id'), function ($q) use ($request) {
    //         $q->whereHas('block', function ($blockQuery) use ($request) {
    //             $blockQuery->where('district_id', $request->district_id);
    //         });
    //     });

    //     // Block filter
    //     $query->when($request->filled('block_id'), function ($q) use ($request) {
    //         $q->where('block_id', $request->block_id);
    //     });

    //     // Laptop code filter
    //     $query->when($request->filled('laptop_code'), function ($q) use ($request) {
    //         $q->where('laptop_code', 'LIKE', '%' . trim($request->laptop_code) . '%');
    //     });

    //     // Pagination
    //     $laptops = $query
    //         ->latest('id')
    //         ->paginate(10)
    //         ->withQueryString();

    //     // Filter dropdown data
    //     $blocks = Block::with('district')
    //         ->orderBy('name')
    //         ->get();

    //     $districts = \App\Models\District::orderBy('name')
    //         ->get();

    //     return view('laptops.index', compact(
    //         'laptops',
    //         'blocks',
    //         'districts'
    //     ));
    // }

    public function show(Laptop $laptop)
    {
        $this->authorize('view', $laptop);
        $laptop->load(['block.district', 'assignments.user', 'assignments.laptop', 'tickets.raiser', 'tickets.resolution.resolver', 'tickets.statusHistories.changer']);
        return view('laptops.show', compact('laptop'));
    }
    public function myLaptop()
    {
        $assignments = auth()->user()->activeAssignments()->with('laptop.block.district')->latest('assigned_at')->get();
        abort_unless($assignments->isNotEmpty(), 404, 'No active laptop is assigned to your account.');
        return view('employee.my-laptop', compact('assignments'));
    }
    public function store(Request $request)
    {
        $data = $request->validate(['laptop_code' => 'required|string|max:100|unique:laptops', 'laptop_name' => 'required|string|max:150', 'model' => 'nullable|string|max:150', 'serial_number' => 'nullable|string|max:150|unique:laptops', 'block_id' => 'required|exists:blocks,id', 'asset_status' => 'required|in:Active,Under Repair,Damaged,Retired,Lost']);
        $data['created_by'] = auth()->id();
        Laptop::create($data);
        return back()->with('success', 'Laptop created successfully.');
    }
    public function update(Request $request, Laptop $laptop)
    {
        $data = $request->validate(['laptop_name' => 'required|string|max:150', 'model' => 'nullable|string|max:150', 'block_id' => 'required|exists:blocks,id', 'asset_status' => 'required|in:Active,Under Repair,Damaged,Retired,Lost']);
        $data['updated_by'] = auth()->id();
        $laptop->update($data);
        return back()->with('success', 'Laptop updated successfully.');
    }
}
