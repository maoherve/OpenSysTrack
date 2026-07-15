<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rules\Enum;
use App\Enums\AssetType;
use App\Enums\AssetStatus;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::all();

        return view('assets.index', [
            'assets' => $assets
        ]);
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => [
                'required',
                new Enum(AssetType::class),
            ],
            'brand' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255|unique:assets',
            'status' => [
                'required',
                new Enum(AssetStatus::class),
            ],
            'model' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        Asset::create($validated);

        return redirect()->route('assets.index');
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));//compact transforme une variable PHP en tableau associatif
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => [
                'required',
                new Enum(AssetType::class),
            ],
            'brand' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
            'status' => [
                'required',
                new Enum(AssetStatus::class),
            ],
            'model' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $asset->update($validated);

        return redirect()->route('assets.index');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index');
    }
}
