<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class AssetController extends Controller
{
    public function index(): View
    {
        $assets = Asset::latest()->get();

        $nextNumber = (Asset::max('id') ?? 0) + 1;
        $nextAssetCode = 'AST-NL-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('assets.index', compact('assets', 'nextAssetCode'));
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

        public function exportGeoJson(Request $request): Response
    {
        $query = Asset::query()->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $features = $query->get()->map(function (Asset $asset) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $asset->longitude,
                        (float) $asset->latitude,
                    ],
                ],
                'properties' => [
                    'id' => $asset->id,
                    'asset_code' => $asset->asset_code,
                    'name' => $asset->name,
                    'category' => $asset->category,
                    'status' => $asset->status,
                    'notes' => $asset->notes,
                    'updated_at' => $asset->updated_at?->toIso8601String(),
                ],
            ];
        })->values();

        $geoJson = [
            'type' => 'FeatureCollection',
            'name' => 'Nilai_Geospatial_Assets',
            'features' => $features,
        ];

        $filename = 'nilai-assets-' . now()->format('Y-m-d-His') . '.geojson';

        return response(
            json_encode($geoJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            200,
            [
                'Content-Type' => 'application/geo+json',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

}
