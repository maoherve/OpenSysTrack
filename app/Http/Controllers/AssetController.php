<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Models\User;

class AssetController extends Controller
{
    public function index()// Affiche la liste des équipements
    {
        $assets = Asset::all();

        return view('assets.index', [
            'assets' => $assets
        ]);
    }

    public function create()// Affiche le formulaire de création
    {
        $users = User::all();
        return view('assets.create', compact('users'));
    }

    public function store(StoreAssetRequest $request)//Validation déléguée au Form Request/, verif et validation en bdd
    {
        Asset::create($request->validated());

        return redirect()
            ->route('assets.index')
            ->with('success', 'Équipement créé avec succès.');
    }

    public function edit(Asset $asset)//call edit form
    {
        $users = User::all();
        return view('assets.edit', compact('asset', 'usersre'));//compact convertit la variable $asset en ['asset' => $asset]
    }

    public function update(UpdateAssetRequest $request, Asset $asset)//Validation déléguée au Form Request/, verif et validation en bdd
    {
        $asset->update($request->validated());

        return redirect()
            ->route('assets.index')
            ->with('success', 'Équipement modifié avec succès.');
    }

    public function destroy(Asset $asset)// delete
    {
        $asset->delete();
        return redirect()
            ->route('assets.index')
            ->with('success', 'Équipement supprimé avec succès.');
    }
}
