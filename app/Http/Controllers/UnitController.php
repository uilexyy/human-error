<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::withCount('humanErrors')->orderBy('name')->paginate(15);

        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:units,name',
        ]);

        Unit::create($validated);

        return to_route('units.index')
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:units,name,'.$unit->id,
        ]);

        $unit->update($validated);

        return to_route('units.index')
            ->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->humanErrors()->exists()) {
            return to_route('units.index')
                ->with('error', 'Unit tidak bisa dihapus karena masih memiliki catatan error.');
        }

        $unit->delete();

        return to_route('units.index')
            ->with('success', 'Unit berhasil dihapus.');
    }
}
