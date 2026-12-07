<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Field Inspection</h2>
                <p class="text-xs text-gray-500 mt-0.5">Record an on-site asset condition report and upload field photo evidence</p>
            </div>
            <a href="{{ route('inspections.index') }}"
                class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50">
                View Inspection History &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <form method="POST" action="{{ route('inspections.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="asset_id" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Target Geospatial Asset</label>
                        <select id="asset_id" name="asset_id" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Select Registered Asset --</option>
                            @foreach ($assets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('asset_id', $selectedAssetId) == $asset->id)>
                                    {{ $asset->asset_code }} — {{ $asset->name }} ({{ $asset->category }})
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="condition_status" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Assessed Condition Status</label>
                            <select id="condition_status" name="condition_status" required
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="Operational" @selected(old('condition_status') === 'Operational')>Operational</option>
                                <option value="Needs Repair" @selected(old('condition_status') === 'Needs Repair')>Needs Repair</option>
                                <option value="Under Maintenance" @selected(old('condition_status') === 'Under Maintenance')>Under Maintenance</option>
                            </select>
                            <p class="text-[11px] text-gray-400 mt-1">Automatically updates the asset's live status on the map.</p>
                            @error('condition_status') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="inspected_at" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Inspection Date & Time</label>
                            <input type="datetime-local" id="inspected_at" name="inspected_at"
                                    value="{{ old('inspected_at', now()->format('Y-m-d\TH:i')) }}" required
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('inspected_at') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="remarks" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Field Observation Remarks</label>
                        <textarea id="remarks" name="remarks" rows="4" required
                                placeholder="Describe structural condition, accessibility, or required maintenance actions..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('remarks') }}</textarea>
                        @error('remarks') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="photo" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Site Photo Evidence (Optional, Max 5MB)</label>
                        <input type="file" id="photo" name="photo" accept="image/*" onchange="previewInspectionPhoto(event)"
                                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('photo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror

                        <div id="photo-preview-wrapper" class="hidden mt-3">
                            <p class="text-[11px] font-medium text-gray-500 mb-1">Selected Image Preview:</p>
                            <img id="photo-preview" src="" alt="Preview" class="h-44 w-auto rounded-lg border border-gray-200 object-cover shadow-xs">
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
                        <a href="{{ route('assets.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900">Cancel</a>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                            Submit Inspection Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewInspectionPhoto(event) {
            const file = event.target.files[0];
            const wrapper = document.getElementById('photo-preview-wrapper');
            const img = document.getElementById('photo-preview');

            if (!file) {
                wrapper.classList.add('hidden');
                return;
            }

            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('hidden');
        }
    </script>
</x-app-layout>