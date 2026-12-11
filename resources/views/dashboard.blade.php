<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Operational Command Dashboard</h2>
                <p class="text-xs text-gray-500 mt-0.5">Live geospatial asset overview, condition metrics, and recent field inspection activity</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('assets.index') }}"
                    class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Open Full Asset Map
                </a>
                <a href="{{ route('inspections.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    + Log Inspection
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- KPI Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-xs">
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Registered Assets</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <div class="text-3xl font-bold text-gray-900">{{ $totalAssets }}</div>
                        <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">WGS84 Pins</span>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-xs">
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Operational</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <div class="text-3xl font-bold text-emerald-600">{{ $operationalCount }}</div>
                        <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Healthy</span>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-xs">
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Needs Attention</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <div class="text-3xl font-bold text-rose-600">{{ $needsRepairCount + $maintenanceCount }}</div>
                        <span class="text-xs font-medium text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full">
                            {{ $needsRepairCount }} Repair &bull; {{ $maintenanceCount }} Maint.
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-xs">
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Field Inspections</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <div class="text-3xl font-bold text-indigo-600">{{ $totalInspections }}</div>
                        <a href="{{ route('inspections.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">View Logs &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Main Grid: Interactive Overview Map (Left) + Attention & Recent Inspections (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">Spatial Asset Overview Map</h3>
                            <p class="text-[11px] text-gray-500">Click any pin to view asset details or launch a field inspection</p>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-medium text-gray-600">
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Operational</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>Repair</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Maint.</span>
                        </div>
                    </div>
                    <div id="dashboard-map" class="w-full z-0" style="height: 430px;"></div>
                </div>

                <!-- Right Column: Assets Requiring Attention & Recent Inspections -->
                <div class="space-y-6">
                    <!-- Assets Requiring Attention -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-800">Assets Requiring Attention</h3>
                            <span class="text-[11px] font-semibold text-rose-600">{{ $attentionAssets->count() }} Active</span>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse ($attentionAssets as $item)
                                <div class="px-5 py-3 flex items-center justify-between gap-2 hover:bg-gray-50">
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-gray-900 truncate">{{ $item->name }}</div>
                                        <div class="text-[11px] text-gray-500">{{ $item->asset_code }} &bull; {{ $item->status }}</div>
                                    </div>
                                    <a href="{{ route('inspections.create', ['asset_id' => $item->id]) }}"
                                        class="shrink-0 px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold rounded-md transition">
                                        Inspect
                                    </a>
                                </div>
                            @empty
                                <div class="px-5 py-6 text-center text-xs text-gray-500">
                                    All registered assets are currently operational.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Field Inspections -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-800">Recent Field Inspections</h3>
                            <a href="{{ route('inspections.index') }}" class="text-[11px] font-semibold text-indigo-600 hover:underline">All Logs</a>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse ($recentInspections as $log)
                                @php
                                    $dotColor = match ($log->condition_status) {
                                        'Operational' => 'bg-emerald-500',
                                        'Needs Repair' => 'bg-rose-500',
                                        default => 'bg-amber-500',
                                    };
                                @endphp
                                <div class="px-5 py-3 space-y-1 hover:bg-gray-50">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-gray-900 truncate">{{ $log->asset->name ?? 'Deleted Asset' }}</span>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-gray-600 shrink-0">
                                            <span class="w-2 h-2 rounded-full {{ $dotColor }}"></span>
                                            {{ $log->condition_status }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-gray-600 line-clamp-1">{{ $log->remarks }}</p>
                                    <div class="text-[10px] text-gray-400">
                                        {{ $log->inspected_at->diffForHumans() }} &bull; by {{ $log->user->name ?? 'System' }}
                                    </div>
                                </div>
                            @empty
                                <div class="px-5 py-6 text-center text-xs text-gray-500">
                                    No inspections recorded yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Priority Maintenance & Recent Field Inspections -->
<div class="mt-6 pt-6 border-t border-gray-200 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Left: Assets Requiring Attention -->
    <div class="bg-gray-50/70 rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 bg-white border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wide text-gray-800">Assets Requiring Attention</h3>
                <p class="text-[11px] text-gray-500">Assets flagged as Needs Repair or Under Maintenance</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                {{ $attentionAssets->count() }} Flagged
            </span>
        </div>
        <div class="divide-y divide-gray-200 bg-white">
            @forelse ($attentionAssets as $item)
                <div class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-gray-50">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-gray-900 truncate">{{ $item->name }}</div>
                        <div class="text-[11px] text-gray-500">{{ $item->asset_code }} &bull; {{ $item->status }}</div>
                    </div>
                    <a href="{{ route('inspections.create', ['asset_id' => $item->id]) }}"
                        class="shrink-0 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-semibold rounded-md transition">
                        + Inspect
                    </a>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-xs text-gray-500">
                    All registered assets are currently operational.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right: Recent Field Inspections -->
    <div class="bg-gray-50/70 rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 bg-white border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wide text-gray-800">Recent Field Inspections</h3>
                <p class="text-[11px] text-gray-500">Total Logs Recorded: <span class="font-semibold text-indigo-600">{{ $totalInspections }}</span></p>
            </div>
            <a href="{{ route('inspections.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                View All &rarr;
            </a>
        </div>
        <div class="divide-y divide-gray-200 bg-white">
            @forelse ($recentInspections as $log)
                @php
                    $badgeClass = match ($log->condition_status) {
                        'Operational' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Needs Repair' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <div class="px-4 py-3 flex items-start justify-between gap-3 hover:bg-gray-50">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-gray-900 truncate">{{ $log->asset->name ?? 'Deleted Asset' }}</div>
                        <p class="text-[11px] text-gray-600 line-clamp-1 mt-0.5">{{ $log->remarks }}</p>
                        <div class="text-[10px] text-gray-400 mt-0.5">
                            {{ $log->inspected_at->diffForHumans() }} &bull; by {{ $log->user->name ?? 'System' }}
                        </div>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                        {{ $log->condition_status }}
                    </span>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-xs text-gray-500">
                    No field inspections recorded yet.
                </div>
            @endforelse
        </div>
    </div>
</div>
</x-app-layout>

    <link rel="stylesheet" href="https://unpkg.com" />
    <script src="https://unpkg.com"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dashboardMap = L.map('dashboard-map').setView([2.8185, 101.7972], 14);

            const proto = 'ht' + 'tps:';
            const osmPath = [proto, '', '{s}.tile.openstreetmap.org', '{z}', '{x}', '{y}.png'].join('/');
            const satPath = [proto, '', 'mt{s}.google.com', 'vt', 'lyrs=y&x={x}&y={y}&z={z}'].join('/');

            const streetLayer = L.tileLayer(osmPath, {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(dashboardMap);

            const satelliteLayer = L.tileLayer(satPath, {
                maxZoom: 20,
                subdomains: ['0', '1', '2', '3'],
                attribution: '&copy; Google Maps'
            });

            L.control.layers({
                'Street Map': streetLayer,
                'Satellite Imagery': satelliteLayer
            }).addTo(dashboardMap);

            const assets = @json($assets);
            const baseInspectionUrl = @json(route('inspections.create'));
            const statusColors = {
                'Operational': '#10b981',
                'Needs Repair': '#f43f5e',
                'Under Maintenance': '#f59e0b'
            };

            const bounds = [];

            assets.forEach(function (asset) {
                const lat = Number(asset.latitude);
                const lng = Number(asset.longitude);
                if (isNaN(lat) || isNaN(lng)) return;

                bounds.push([lat, lng]);
                const color = statusColors[asset.status] || '#6366f1';
                const noteText = asset.notes ? '<br><small>' + asset.notes + '</small>' : '';
                const targetUrl = baseInspectionUrl + '?asset_id=' + encodeURIComponent(asset.id);

                const popupHtml = '<strong>' + asset.asset_code + ': ' + asset.name + '</strong>' +
                    '<br>' + asset.category + ' &bull; <em>' + asset.status + '</em>' +
                    '<br><small>' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '</small>' +
                    noteText +
                    '<div style="margin-top:8px;padding-top:6px;border-top:1px solid #e5e7eb;">' +
                        '<button type="button" onclick="window.location.href=\'' + targetUrl + '\'" style="width:100%;background:#4f46e5;color:#ffffff;font-size:11px;font-weight:600;padding:5px 8px;border:none;border-radius:6px;cursor:pointer;">+ Log Inspection</button>' +
                    '</div>';

                L.circleMarker([lat, lng], {
                    radius: 9,
                    fillColor: color,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                }).addTo(dashboardMap)
                    .bindTooltip('<strong>' + asset.name + ' (' + asset.asset_code + ')</strong><br>Status: ' + asset.status)
                    .bindPopup(popupHtml);
            });

            if (bounds.length > 0) {
                dashboardMap.fitBounds(bounds, { maxZoom: 15 });
            }
            
            const legend = L.control({ position: 'bottomleft' });
            legend.onAdd = function () {
                const div = L.DomUtil.create('div', 'border border-gray-200 rounded-lg shadow-md text-[11px] text-gray-700');
                div.style.background = 'rgba(255, 255, 255, 0.95)';
                div.style.padding = '8px 12px';
                div.innerHTML =
                    '<div style="font-weight:700;font-size:10px;text-transform:uppercase;letter-spacing:0.05em;color:#4b5563;margin-bottom:4px;">Asset Status Legend</div>' +
                    '<div style="display:flex;align-items:center;gap:6px;margin-bottom:2px;"><span style="width:9px;height:9px;border-radius:9999px;background:#10b981;display:inline-block;"></span> Operational</div>' +
                    '<div style="display:flex;align-items:center;gap:6px;margin-bottom:2px;"><span style="width:9px;height:9px;border-radius:9999px;background:#f43f5e;display:inline-block;"></span> Needs Repair</div>' +
                    '<div style="display:flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:9999px;background:#f59e0b;display:inline-block;"></span> Under Maintenance</div>';
                return div;
            };
            legend.addTo(dashboardMap);

        });
    </script>