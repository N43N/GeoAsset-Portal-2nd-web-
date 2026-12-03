<x-app-layout>
    @if (session('login_toast'))
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 4000)"
             x-show="show"
             x-transition.opacity.duration.500ms
             class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-gray-900 text-white text-sm px-4 py-3 rounded-lg shadow-lg border border-gray-700">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
            <span>{{ session('login_toast') }}</span>
        </div>
    @endif

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Section 1: Spatial Asset Registry Overview Card -->
            <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <div>
                        <h2 class="font-semibold text-lg text-gray-800">
                            Spatial Asset Registry — Overview
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Live status breakdown and hover map for Nilai infrastructure pins.
                        </p>
                    </div>
                    <a href="{{ route('assets.index') }}"
                       class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-md shadow-sm">
                        Manage Assets &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column (1/3): Stacked KPI Summary Cards -->
                    <div class="space-y-3">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-medium">Total Assets</p>
                                <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $assets->count() }}</p>
                            </div>
                            <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-emerald-600 uppercase font-medium">Operational</p>
                                <p class="text-2xl font-bold text-emerald-700 mt-0.5">{{ $assets->where('status', 'Operational')->count() }}</p>
                            </div>
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-red-600 uppercase font-medium">Needs Repair</p>
                                <p class="text-2xl font-bold text-red-700 mt-0.5">{{ $assets->where('status', 'Needs Repair')->count() }}</p>
                            </div>
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-amber-600 uppercase font-medium">Under Maintenance</p>
                                <p class="text-2xl font-bold text-amber-700 mt-0.5">{{ $assets->where('status', 'Under Maintenance')->count() }}</p>
                            </div>
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        </div>
                    </div>

                    <!-- Right Column (2/3): Compact Overview Map with Hover Tooltips -->
                    <div class="lg:col-span-2 bg-gray-50 p-3 rounded-lg border border-gray-200 flex flex-col">
                        <div class="mb-2 px-1">
                            <h3 class="font-semibold text-gray-800 text-sm">Live Field Asset Map — Nilai</h3>
                            <p class="text-xs text-gray-500">Hover over any pin to view location name and status.</p>
                        </div>

                        <div id="dashboard-map" style="height: 460px;" class="w-full rounded-md z-0"></div>

                        <div class="mt-2 flex items-center gap-4 text-xs text-gray-600 px-1">
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Operational</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span> Needs Repair</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Under Maintenance</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const map = L.map('dashboard-map').setView([2.8185, 101.7972], 14);

            const proto = 'ht' + 'tps:';
            const tilePath = [proto, '', '{s}.tile.openstreetmap.org', '{z}', '{x}', '{y}.png'].join('/');

            L.tileLayer(tilePath, {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const assets = @json($assets);
            const statusColors = {
                'Operational': '#10b981',
                'Needs Repair': '#ef4444',
                'Under Maintenance': '#f59e0b'
            };

            assets.forEach(asset => {
                const color = statusColors[asset.status] || '#6366f1';
                const tooltipHtml = '<strong>' + asset.name + '</strong> (' + asset.asset_code + ')' +
                    '<br>Status: <strong>' + asset.status + '</strong>';

                L.circleMarker([asset.latitude, asset.longitude], {
                    radius: 9,
                    fillColor: color,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                })
                .addTo(map)
                .bindTooltip(tooltipHtml, { direction: 'top', offset: [0, -6] });
            });
        });
    </script>
</x-app-layout>
