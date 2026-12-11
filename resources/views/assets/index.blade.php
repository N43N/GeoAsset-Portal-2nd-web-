<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Spatial Asset Registry — Nilai Operations
            </h2>
            <span class="text-xs px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-800 font-medium uppercase">
                Role: {{ auth()->user()->role }}
            </span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-semibold text-gray-800 mb-1">Register New Asset</h3>
                    <p class="text-xs text-gray-500 mb-4">Click anywhere on the map to auto-fill WGS84 coordinates.</p>

                    <form method="POST" action="{{ route('assets.store') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-700">Asset Code</label>
                            <input type="text" name="asset_code" required id="asset_code" value="{{ old('asset_code', $nextAssetCode) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Asset Name</label>
                            <input type="text" name="name" placeholder="Jalan BBN 1/2 Lamp Post" required id="name"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Category</label>
                                <select name="category" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                                    <option value="Streetlight">Streetlight</option>
                                    <option value="Drainage">Drainage</option>
                                    <option value="Telco Tower">Telco Tower</option>
                                    <option value="Client Site">Client Site</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Status</label>
                                <select name="status" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                                    <option value="Operational">Operational</option>
                                    <option value="Needs Repair">Needs Repair</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Latitude</label>
                                <input type="text" id="lat-input" name="latitude" value="2.8185000" required id="latitude"
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm bg-gray-50 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Longitude</label>
                                <input type="text" id="lng-input" name="longitude" value="101.7972000" required id="longitude"
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm bg-gray-50 shadow-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Field Notes</label>
                            <textarea name="notes" rows="2" placeholder="Optional condition notes..."
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm">
                            Save Spatial Asset
                        </button>
                    </form>
                </div>

            <div class="lg:col-span-2 bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex flex-col">
                
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <input type="text" id="filter-search" placeholder="Search code or name..."
                        class="w-48 rounded-md border-gray-300 text-xs py-1.5">

                        <select id="filter-category" class="w-40 rounded-md border-gray-300 text-xs py-1.5 pr-8">
                            <option value="">All Categories</option>
                            <option value="Streetlight">Streetlight</option>
                            <option value="Drainage">Drainage</option>
                            <option value="Telco Tower">Telco Tower</option>
                            <option value="Client Site">Client Site</option>
                        </select>

                        <select id="filter-status" class="w-44 rounded-md border-gray-300 text-xs py-1.5 pr-8">
                            <option value="">All Statuses</option>
                            <option value="Operational">Operational</option>
                            <option value="Needs Repair">Needs Repair</option>
                            <option value="Under Maintenance">Under Maintenance</option>
                        </select>
                    </div>

                    <span id="visible-count" class="text-xs text-gray-500 font-medium">
                        Showing {{ $assets->count() }} assets
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    
                    <a id="export-geojson-btn" href="{{ route('assets.export.geojson') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md shadow-xs transition">
                        <span>Export GeoJSON</span>
                    </a>

                    <input type="file" id="geojson-overlay-input" accept=".geojson,.json,application/geo+json,application/json" class="hidden">
                    <button type="button" onclick="document.getElementById('geojson-overlay-input').click()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-md shadow-xs transition">
                        <span>Overlay .geojson</span>
                    </button>

                    <button type="button" id="clear-geojson-btn" onclick="clearGeoJsonOverlay()"
                            class="hidden inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold rounded-md transition">
                        <span>Clear Overlay</span>
                    </button>

                    <div class="flex items-center gap-1.5 border-l border-gray-200 pl-3">
                        <select id="buffer-radius" class="rounded-md border-gray-300 text-xs py-1.5 pl-2.5 pr-7 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="500">500 m</option>
                            <option value="1000" selected>1 km</option>
                            <option value="2000">2 km</option>
                        </select>

                        <button type="button" id="toggle-buffer-btn" onclick="toggleBufferMode()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md shadow-xs transition">
                            <span>Buffer Check: OFF</span>
                        </button>

                        <button type="button" id="clear-buffer-btn" onclick="clearBufferZone()"
                                class="hidden inline-flex items-center px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold rounded-md transition">
                            <span>Clear</span>
                        </button>
                    </div>

                </div>

                <div id="buffer-result-banner" class="hidden mb-3 rounded-lg bg-indigo-50 border border-indigo-200 px-3.5 py-2 text-xs text-indigo-900 flex items-center justify-between">
                    <span id="buffer-result-text" class="font-medium"></span>
                </div>

                <div id="asset-map" style="height: 460px;" class="w-full rounded-md z-0"></div>
                    <div class="mt-2 flex items-center gap-4 text-xs text-gray-600 px-1">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Operational</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span> Needs Repair</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Under Maintenance</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800 text-sm">Registered Infrastructure Assets ({{ $assets->count() }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-2.5 text-left">Code</th>
                                <th class="px-4 py-2.5 text-left">Name</th>
                                <th class="px-4 py-2.5 text-left">Category</th>
                                <th class="px-4 py-2.5 text-left">Coordinates</th>
                                <th class="px-4 py-2.5 text-left">Status</th>
                                <th class="px-4 py-2.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($assets as $asset)
                                <tr class="hover:bg-gray-50 asset-row"
                                    data-search="{{ strtolower($asset->asset_code . ' ' . $asset->name) }}"
                                    data-category="{{ $asset->category }}"
                                    data-status="{{ $asset->status }}">
                                    <td class="px-4 py-2.5 font-mono text-xs font-semibold text-indigo-600">{{ $asset->asset_code }}</td>
                                    <td class="px-4 py-2.5 font-medium text-gray-900">{{ $asset->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $asset->category }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs text-gray-500">
                                        {{ number_format($asset->latitude, 5) }}, {{ number_format($asset->longitude, 5) }}
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <form method="POST" action="{{ route('assets.update', $asset) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="name" value="{{ $asset->name }}">
                                            <input type="hidden" name="category" value="{{ $asset->category }}">
                                            <input type="hidden" name="notes" value="{{ $asset->notes }}">
                                            <select name="status" onchange="this.form.submit()" class="rounded border-gray-300 text-xs py-1">
                                                @foreach (['Operational', 'Needs Repair', 'Under Maintenance'] as $st)
                                                    <option value="{{ $st }}" @selected($asset->status === $st)>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-4 py-2.5 text-right space-x-2">
                                            <button type="button" onclick="flyToAsset({{ $asset->latitude }}, {{ $asset->longitude }})"
                                                class="text-xs text-indigo-600 hover:underline font-medium">
                                                Locate
                                            </button>

                                            <button type="button" onclick='openEditModal(@json($asset))'
                                                class="text-xs text-amber-600 hover:underline font-medium">
                                                Edit
                                            </button>

                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="inline"
                                                onsubmit="return confirm('Delete this asset?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-600 hover:underline font-medium">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Edit Asset Modal -->
            <div id="edit-modal" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-5 space-y-4">
                    <div class="flex items-center justify-between border-b pb-2">
                        <h3 class="font-semibold text-gray-800 text-sm">Edit Asset (<span id="edit-code-label" class="font-mono text-indigo-600"></span>)</h3>
                        <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                    </div>

                    <form id="edit-asset-form" method="POST" action="" class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Asset Name</label>
                            <input type="text" id="edit-name" name="name" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Category</label>
                                <select id="edit-category" name="category" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    <option value="Streetlight">Street light</option>
                                    <option value="Streetlight">Streetlight</option>
                                    <option value="Drainage">Drainage</option>
                                    <option value="Telco Tower">Telco Tower</option>
                                    <option value="Client Site">Client Site</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Status</label>
                                <select id="edit-status" name="status" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    <option value="Operational">Operational</option>
                                    <option value="Needs Repair">Needs Repair</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Latitude</label>
                                <input type="text" id="edit-lat" name="latitude" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Longitude</label>
                                <input type="text" id="edit-lng" name="longitude" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Field Notes</label>
                            <textarea id="edit-notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 text-sm"></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="closeEditModal()" class="px-3 py-1.5 text-xs rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-1.5 text-xs rounded-md bg-indigo-600 hover:bg-indigo-700 text-white font-medium">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const center = [2.8185, 101.7972];
            const map = L.map('asset-map').setView(center, 14);

            const proto = 'ht' + 'tps:';
            const osmPath = [proto, '', '{s}.tile.openstreetmap.org', '{z}', '{x}', '{y}.png'].join('/');
            const satPath = [proto, '', 'mt{s}.google.com', 'vt', 'lyrs=y&x={x}&y={y}&z={z}'].join('/');

            const streetLayer = L.tileLayer(osmPath, {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const satelliteLayer = L.tileLayer(satPath, {
                maxZoom: 20,
                subdomains: ['0', '1', '2', '3'],
                attribution: '&copy; Google Maps'
            });

            L.control.layers({
                'Street Map': streetLayer,
                'Satellite Imagery': satelliteLayer
            }).addTo(map);


            const assets = @json($assets);
            const markerLayer = L.layerGroup().addTo(map);
            const statusColors = {
                'Operational': '#10b981',
                'Needs Repair': '#ef4444',
                'Under Maintenance': '#f59e0b'
            };

            function renderMapAndTable() {
                const query = document.getElementById('filter-search').value.toLowerCase().trim();
                const cat = document.getElementById('filter-category').value;
                const st = document.getElementById('filter-status').value;
                markerLayer.clearLayers();
                const logInspectionBaseUrl = "{{ route('inspections.create') }}";

                let count = 0;
                assets.forEach(asset => {
                    const searchTarget = (asset.asset_code + ' ' + asset.name).toLowerCase();
                    const matchQuery = !query || searchTarget.includes(query);
                    const matchCat = !cat || asset.category === cat;
                    const matchSt = !st || asset.status === st;
                    if (!matchQuery || !matchCat || !matchSt) return;

                    count++;
                    const color = statusColors[asset.status] || '#6366f1';
                    const noteText = asset.notes ? '<br><small>' + asset.notes + '</small>' : '';
                    const baseInspectionUrl = @json(route('inspections.create'));
                    const targetUrl = baseInspectionUrl + '?asset_id=' + encodeURIComponent(asset.id);
                    const popupHtml = '<strong>' + asset.asset_code + ': ' + asset.name + '</strong>' +
                        '<br>' + asset.category + ' &bull; <em>' + asset.status + '</em>' +
                        '<br><small>' + Number(asset.latitude).toFixed(5) + ', ' + Number(asset.longitude).toFixed(5) + '</small>' +
                        noteText +
                        '<div style="margin-top:8px;padding-top:6px;border-top:1px solid #e5e7eb;">' +
                            '<button type="button" onclick="window.location.href=\'' + targetUrl + '\'" style="width:100%;background:#4f46e5;color:#ffffff;font-size:11px;font-weight:600;padding:5px 8px;border:none;border-radius:6px;cursor:pointer;">+ Log Inspection</button>' +
                        '</div>';


                    L.circleMarker([asset.latitude, asset.longitude], {
                        radius: 9,
                        fillColor: color,
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.9
                    }).addTo(markerLayer).bindPopup(popupHtml);
                });

                document.querySelectorAll('.asset-row').forEach(row => {
                    const matchQuery = !query || row.dataset.search.includes(query);
                    const matchCat = !cat || row.dataset.category === cat;
                    const matchSt = !st || row.dataset.status === st;
                    row.style.display = (matchQuery && matchCat && matchSt) ? '' : 'none';
                });

                document.getElementById('visible-count').textContent = 'Showing ' + count + ' assets';

                    const exportBtn = document.getElementById('export-geojson-btn');
                    if (exportBtn) {
                        const params = new URLSearchParams();
                        if (cat) params.set('category', cat);
                        if (st) params.set('status', st);
                        const baseExportUrl = @json(route('assets.export.geojson'));
                        exportBtn.href = params.toString() ? baseExportUrl + '?' + params.toString() : baseExportUrl;
                    }
                }

            document.getElementById('filter-search').addEventListener('input', renderMapAndTable);
            document.getElementById('filter-category').addEventListener('change', renderMapAndTable);
            document.getElementById('filter-status').addEventListener('change', renderMapAndTable);
            renderMapAndTable();

            let draftPin = null;
            const nextAssetCode = @json($nextAssetCode);
            const reverseGeoBase = ['ht' + 'tps:', '', 'nominatim.openstreetmap.org', 'reverse'].join('/');

            window.fillNewAssetForm = async (lat, lng) => {
                const codeInput = document.getElementById('asset_code');
                const nameInput = document.getElementById('name');
                const latInput = document.getElementById('lat-input');
                const lngInput = document.getElementById('lng-input');

                if (latInput) latInput.value = Number(lat).toFixed(7);
                if (lngInput) lngInput.value = Number(lng).toFixed(7);
                if (codeInput) codeInput.value = nextAssetCode;

                if (nameInput) {
                    nameInput.value = 'Detecting Nilai street/landmark...';
                    try {
                        const res = await fetch(reverseGeoBase + '?format=jsonv2&lat=' + lat + '&lon=' + lng);
                        const data = await res.json();
                        const addr = data.address || {};
                        const placeName = addr.amenity || addr.building || addr.road || addr.suburb || 'Nilai Asset';
                        nameInput.value = placeName;
                    } catch (e) {
                        nameInput.value = '';
                    }
                    nameInput.focus();
                }
            };

            let bufferMode = false;
            let bufferCircle = null;
            let bufferCenterMarker = null;
            let lastBufferLatLng = null;

            window.toggleBufferMode = () => {
                bufferMode = !bufferMode;
                const btn = document.getElementById('toggle-buffer-btn');
                if (bufferMode) {
                    btn.innerHTML = '<span>Buffer Check: ON (Click Map)</span>';
                    btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                    btn.classList.add('bg-amber-600', 'hover:bg-amber-700');
                } else {
                    btn.innerHTML = '<span>Buffer Check: OFF</span>';
                    btn.classList.remove('bg-amber-600', 'hover:bg-amber-700');
                    btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                }
            };

            function drawBufferAt(latlng) {
                lastBufferLatLng = latlng;
                const radiusMeters = Number(document.getElementById('buffer-radius').value || 1000);

                if (bufferCircle) map.removeLayer(bufferCircle);
                if (bufferCenterMarker) map.removeLayer(bufferCenterMarker);

                bufferCircle = L.circle(latlng, {
                    radius: radiusMeters,
                    color: '#4f46e5',
                    weight: 2,
                    fillColor: '#6366f1',
                    fillOpacity: 0.14
                }).addTo(map);

                bufferCenterMarker = L.circleMarker(latlng, {
                    radius: 6,
                    fillColor: '#4f46e5',
                    color: '#ffffff',
                    weight: 2,
                    fillOpacity: 1
                }).addTo(map).bindTooltip('Buffer Center (' + (radiusMeters >= 1000 ? (radiusMeters / 1000) + ' km' : radiusMeters + ' m') + ')');

                const insideAssets = assets.filter((a) => {
                    const d = map.distance(latlng, L.latLng(Number(a.latitude), Number(a.longitude)));
                    return d <= radiusMeters;
                });

                const labelDist = radiusMeters >= 1000 ? (radiusMeters / 1000) + ' km' : radiusMeters + ' m';
                const namesList = insideAssets.length > 0
                    ? ' — ' + insideAssets.map((a) => a.asset_code + ' (' + a.name + ')').join(', ')
                    : '';

                document.getElementById('buffer-result-text').textContent =
                    'Proximity Analysis: ' + insideAssets.length + ' asset(s) within ' + labelDist + ' radius' + namesList;
                document.getElementById('buffer-result-banner').classList.remove('hidden');
                document.getElementById('clear-buffer-btn').classList.remove('hidden');
            }

            document.getElementById('buffer-radius').addEventListener('change', () => {
                if (lastBufferLatLng) drawBufferAt(lastBufferLatLng);
            });

            window.clearBufferZone = () => {
                if (bufferCircle) map.removeLayer(bufferCircle);
                if (bufferCenterMarker) map.removeLayer(bufferCenterMarker);
                bufferCircle = null;
                bufferCenterMarker = null;
                lastBufferLatLng = null;
                document.getElementById('buffer-result-banner').classList.add('hidden');
                document.getElementById('clear-buffer-btn').classList.add('hidden');
            };

            map.on('click', (e) => {
                if (bufferMode) {
                    drawBufferAt(e.latlng);
                    return;
                }
                const { lat, lng } = e.latlng;
                const popupHtml = '<div style="text-align:center;font-size:12px;">' +
                    '<strong>New Asset Location</strong><br>' +
                    '<small style="color:#6b7280;">' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '</small>' +
                    '<div style="margin-top:6px;">' +
                        '<button type="button" onclick="fillNewAssetForm(' + lat + ', ' + lng + ')" ' +
                        'style="background:#4f46e5;color:#ffffff;border:none;border-radius:6px;padding:5px 10px;font-size:11px;font-weight:600;cursor:pointer;">' +
                        'Auto-Fill Form (' + nextAssetCode + ')' +
                        '</button>' +
                    '</div>' +
                '</div>';

                if (draftPin) {
                    draftPin.setLatLng(e.latlng).setPopupContent(popupHtml).openPopup();
                } else {
                    draftPin = L.marker(e.latlng).addTo(map).bindPopup(popupHtml).openPopup();
                }
            });

            let externalGeoJsonLayer = null;
            const geoInput = document.getElementById('geojson-overlay-input');

            if (geoInput) {
                geoInput.addEventListener('change', (event) => {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        try {
                            const geoData = JSON.parse(e.target.result);
                            if (externalGeoJsonLayer) {
                                map.removeLayer(externalGeoJsonLayer);
                            }

                            externalGeoJsonLayer = L.geoJSON(geoData, {
                                style: {
                                    color: '#4f46e5',
                                    weight: 2.5,
                                    opacity: 0.9,
                                    fillColor: '#6366f1',
                                    fillOpacity: 0.15,
                                    dashArray: '5, 5'
                                },
                                pointToLayer: (feature, latlng) => {
                                    return L.circleMarker(latlng, {
                                        radius: 7,
                                        fillColor: '#4f46e5',
                                        color: '#ffffff',
                                        weight: 2,
                                        fillOpacity: 0.85
                                    });
                                },
                                onEachFeature: (feature, layer) => {
                                    if (feature.properties) {
                                        const lines = Object.entries(feature.properties)
                                            .filter((entry) => entry[1] !== null && entry[1] !== '')
                                            .slice(0, 6)
                                            .map((entry) => '<strong>' + entry[0] + ':</strong> ' + entry[1]);
                                        if (lines.length > 0) {
                                            layer.bindPopup('<strong>Overlay Feature</strong><br>' + lines.join('<br>'));
                                        }
                                    }
                                }
                            }).addTo(map);

                            const bounds = externalGeoJsonLayer.getBounds();
                            if (bounds.isValid()) {
                                map.fitBounds(bounds, { maxZoom: 16 });
                            }

                            const clearBtn = document.getElementById('clear-geojson-btn');
                            if (clearBtn) clearBtn.classList.remove('hidden');
                        } catch (err) {
                            alert('Invalid GeoJSON file. Please select a valid .geojson or .json file.');
                        }
                        event.target.value = '';
                    };
                    reader.readAsText(file);
                });
            }

            window.clearGeoJsonOverlay = () => {
                if (externalGeoJsonLayer) {
                    map.removeLayer(externalGeoJsonLayer);
                    externalGeoJsonLayer = null;
                }
                const clearBtn = document.getElementById('clear-geojson-btn');
                if (clearBtn) clearBtn.classList.add('hidden');
            };


            window.flyToAsset = (lat, lng) => {
                map.flyTo([lat, lng], 17);
            };

            window.openEditModal = (asset) => {
                document.getElementById('edit-code-label').textContent = asset.asset_code;
                document.getElementById('edit-asset-form').action = '/assets/' + asset.id;
                document.getElementById('edit-name').value = asset.name;
                document.getElementById('edit-category').value = asset.category;
                document.getElementById('edit-status').value = asset.status;
                document.getElementById('edit-lat').value = asset.latitude;
                document.getElementById('edit-lng').value = asset.longitude;
                document.getElementById('edit-notes').value = asset.notes || '';
                document.getElementById('edit-modal').classList.remove('hidden');
            };

            window.closeEditModal = () => {
                document.getElementById('edit-modal').classList.add('hidden');
            };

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
            legend.addTo(map);

        });
    </script>
</x-app-layout>
