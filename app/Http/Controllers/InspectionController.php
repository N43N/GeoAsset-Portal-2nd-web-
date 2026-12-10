<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Inspection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InspectionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inspection::with(['asset', 'user'])->latest('inspected_at');

        if ($request->filled('asset_id')) {
            $query->where('asset_id', $request->integer('asset_id'));
        }

        if ($request->filled('condition_status')) {
            $query->where('condition_status', $request->string('condition_status'));
        }

        $inspections = $query->paginate(10)->withQueryString();
        $assets = Asset::orderBy('asset_code')->get();

        return view('inspections.index', compact('inspections', 'assets'));
    }

        public function exportCsv(Request $request): StreamedResponse
    {
        $query = Inspection::with(['asset', 'user'])->latest('inspected_at');

        if ($request->filled('asset_id')) {
            $query->where('asset_id', $request->integer('asset_id'));
        }

        if ($request->filled('condition_status')) {
            $query->where('condition_status', $request->string('condition_status'));
        }

        $inspections = $query->get();
        $filename = 'field-inspections-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($inspections) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Inspection ID',
                'Inspected At',
                'Asset Code',
                'Asset Name',
                'Category',
                'Condition Status',
                'Remarks',
                'Inspector',
                'Has Photo Evidence',
            ]);

            foreach ($inspections as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->inspected_at?->format('Y-m-d H:i:s'),
                    $log->asset->asset_code ?? 'N/A',
                    $log->asset->name ?? 'Deleted Asset',
                    $log->asset->category ?? 'N/A',
                    $log->condition_status,
                    $log->remarks,
                    $log->user->name ?? 'System',
                    $log->photo_path ? 'Yes' : 'No',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function create(Request $request): View
    {
        $assets = Asset::orderBy('asset_code')->get();
        $selectedAssetId = $request->query('asset_id');

        return view('inspections.create', compact('assets', 'selectedAssetId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'condition_status' => ['required', 'in:Operational,Needs Repair,Under Maintenance'],
            'inspected_at' => ['required', 'date'],
            'remarks' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('inspections', 'public');
        }

        Inspection::create([
            'asset_id' => $validated['asset_id'],
            'user_id' => $request->user()->id,
            'condition_status' => $validated['condition_status'],
            'inspected_at' => $validated['inspected_at'],
            'remarks' => $validated['remarks'],
            'photo_path' => $photoPath,
        ]);

        Asset::whereKey($validated['asset_id'])->update([
            'status' => $validated['condition_status'],
        ]);

        return redirect()
            ->route('inspections.index')
            ->with('status', 'Field inspection logged and asset status updated.');
    }

    public function destroy(Request $request, Inspection $inspection): RedirectResponse
    {
        abort_unless($inspection->user_id === $request->user()->id, 403);

        if ($inspection->photo_path) {
            Storage::disk('public')->delete($inspection->photo_path);
        }

        $inspection->delete();

        return redirect()
            ->route('inspections.index')
            ->with('status', 'Inspection record deleted.');
    }
}
