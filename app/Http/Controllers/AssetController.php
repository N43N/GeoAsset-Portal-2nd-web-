<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(): View
    {
        $assets = Asset::with('user')->latest()->get();

        return view('assets.index', compact('assets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'max:50', 'unique:assets,asset_code'],
            'name'       => ['required', 'string', 'max:120'],
            'category'   => ['required', 'in:Streetlight,Drainage,Telco Tower,Client Site'],
            'status'     => ['required', 'in:Operational,Needs Repair,Under Maintenance'],
            'latitude'   => ['required', 'numeric', 'between:-90,90'],
            'longitude'  => ['required', 'numeric', 'between:-180,180'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        $request->user()->assets()->create($validated);

        return back()->with('status', 'Asset registered successfully.');
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Streetlight,Drainage,Telco Tower,Client Site'],
            'status'   => ['required', 'in:Operational,Needs Repair,Under Maintenance'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ]);

        $asset->update($validated);

        return back()->with('status', 'Asset updated.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $asset->delete();

        return back()->with('status', 'Asset removed.');
    }
}
