<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Field Inspection History</h2>
                <p class="text-xs text-gray-500 mt-0.5">Chronological audit log of on-site asset inspections and photo evidence</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 no-print">
                <a href="{{ route('inspections.export.csv', request()->query()) }}"
                    class="inline-flex items-center px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    Export CSV
                </a>
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-3.5 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    Print / Save PDF
                </button>
                <a href="{{ route('inspections.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    + Log New Inspection
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @media print {
            nav, .no-print, form { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>


    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if (session('status'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-4">
                <form method="GET" action="{{ route('inspections.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label for="asset_id" class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1">Filter by Asset</label>
                        <select id="asset_id" name="asset_id" class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Assets</option>
                            @foreach ($assets as $asset)
                                <option value="{{ $asset->id }}" @selected(request('asset_id') == $asset->id)>
                                    {{ $asset->asset_code }} — {{ $asset->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="condition_status" class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1">Condition Status</label>
                        <select id="condition_status" name="condition_status" class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Conditions</option>
                            <option value="Operational" @selected(request('condition_status') === 'Operational')>Operational</option>
                            <option value="Needs Repair" @selected(request('condition_status') === 'Needs Repair')>Needs Repair</option>
                            <option value="Under Maintenance" @selected(request('condition_status') === 'Under Maintenance')>Under Maintenance</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 sm:col-span-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg transition">
                            Apply Filters
                        </button>
                        <a href="{{ route('inspections.index') }}" class="px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-lg transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] font-semibold">
                            <tr>
                                <th class="px-4 py-3 text-left">Inspected At</th>
                                <th class="px-4 py-3 text-left">Asset</th>
                                <th class="px-4 py-3 text-left">Condition</th>
                                <th class="px-4 py-3 text-left">Remarks</th>
                                <th class="px-4 py-3 text-left">Inspector</th>
                                <th class="px-4 py-3 text-center">Evidence</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($inspections as $inspection)
                                @php
                                    $badgeClass = match ($inspection->condition_status) {
                                        'Operational' => 'bg-emerald-100 text-emerald-800',
                                        'Needs Repair' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-gray-700 font-medium">
                                        {{ $inspection->inspected_at->format('d M Y, h:i A') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900">{{ $inspection->asset->name ?? 'Deleted Asset' }}</div>
                                        <div class="text-[11px] text-gray-500">{{ $inspection->asset->asset_code ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                            {{ $inspection->condition_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 max-w-xs">
                                        <p class="line-clamp-2">{{ $inspection->remarks }}</p>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">
                                        {{ $inspection->user->name ?? 'System' }}
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        @if ($inspection->photo_path)
                                            <button type="button"
                                                    onclick="openPhotoModal('{{ asset('storage/' . $inspection->photo_path) }}', '{{ addslashes($inspection->asset->name ?? 'Inspection Photo') }}')"
                                                    class="inline-flex items-center gap-1.5 group">
                                                <img src="{{ asset('storage/' . $inspection->photo_path) }}" alt="Evidence"
                                                    class="h-10 w-14 rounded-md object-cover border border-gray-200 group-hover:ring-2 group-hover:ring-indigo-500">
                                            </button>
                                        @else
                                            <span class="text-gray-400 italic">No photo</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        @if ($inspection->user_id === auth()->id())
                                            <form method="POST" action="{{ route('inspections.destroy', $inspection) }}"
                                                onsubmit="return confirm('Delete this inspection log and its photo evidence?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">
                                                    Delete
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        No field inspection records found yet. Click <span class="font-semibold text-indigo-600">+ Log New Inspection</span> to record your first entry.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($inspections->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $inspections->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="photo-modal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4" onclick="closePhotoModal()">
        <div class="bg-white rounded-xl max-w-2xl w-full overflow-hidden shadow-xl" onclick="event.stopPropagation()">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 id="photo-modal-title" class="text-sm font-semibold text-gray-800">Inspection Evidence</h3>
                <button type="button" onclick="closePhotoModal()" class="text-gray-500 hover:text-gray-800 text-sm font-bold">&times;</button>
            </div>
            <div class="p-4 bg-gray-900 flex justify-center">
                <img id="photo-modal-img" src="" alt="Full Inspection Evidence" class="max-h-[70vh] w-auto rounded-lg">
            </div>
        </div>
    </div>

    <script>
        function openPhotoModal(src, title) {
            document.getElementById('photo-modal-img').src = src;
            document.getElementById('photo-modal-title').textContent = title + ' — Field Photo Evidence';
            document.getElementById('photo-modal').classList.remove('hidden');
        }

        function closePhotoModal() {
            document.getElementById('photo-modal').classList.add('hidden');
            document.getElementById('photo-modal-img').src = '';
        }
    </script>
</x-app-layout>