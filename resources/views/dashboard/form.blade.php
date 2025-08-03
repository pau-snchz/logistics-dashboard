<x-layout>
    <div class="bg-white p-10 rounded-xl">
        <form method="POST" action="{{ route('check.proximity') }}">
            @csrf
            <input type="hidden" name="warehouse_lat" value="14.5995">
            <input type="hidden" name="warehouse_lng" value="120.9842">
            <div class="flex flex-col gap-3 md:flex-row md:justify-between md:gap-3">
                <div class="flex flex-row gap-2 items-center">
                    <label class="font-bold">Delivery Latitude:</label>
                    <input type="text" name="lat" id="delivery_lat" required class="bg-gray-300 rounded-xl p-2">
                </div>
                <div class="flex flex-row gap-2 items-center">
                    <label class="font-bold">Delivery Longitude:</label>
                    <input type="text" name="lng" id="delivery_lng" required class="bg-gray-300 rounded-xl p-2">
                </div>
                <div class="flex flex-row gap-2 items-center">
                    <label class="font-bold">Alert Radius (m):</label>
                    <select name="radius" class="bg-gray-300 p-2 rounded-xl">
                        <option value="100">100m</option>
                        <option value="250" selected>250m</option>
                        <option value="500">500m</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-center m-6">
                <button type="submit" class="text-center font-bold text-white bg-gradient-to-r from-gray-700 via-gray-800 to-gray-900 px-5 py-2 rounded-xl transition duration-200 hover:from-gray-800 hover:via-gray-900 hover:to-black">
                    Check Proximity
                </button>
            </div>
        </form>
        <div id="map" style="height: 400px;" class="rounded-lg"></div>
    </div>
</x-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var warehouse = [{{ $warehouse_lat ?? '14.5995' }}, {{ $warehouse_lng ?? '120.9842' }}];
        var delivery = [{{ $delivery_lat ?? '14.5997' }}, {{ $delivery_lng ?? '120.9845' }}];
        var radius = {{ $radius ?? 250 }};

        var map = L.map('map').setView(warehouse, 15);

        L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://stadiamaps.com/">Stadia Maps</a>, &copy; <a href="https://openmaptiles.org/">OpenMapTiles</a> &copy; <a href="https://openstreetmap.org">OpenStreetMap</a> contributors',
            maxZoom: 20
        }).addTo(map);

        var warehouseMarker = L.marker(warehouse).addTo(map).bindPopup('Warehouse').openPopup();
        var deliveryMarker = L.circleMarker(delivery, {
            color: 'orange',
            fillColor: 'orange',
            fillOpacity: 0.8,
            radius: 10
        }).addTo(map).bindPopup('Delivery').openPopup();

        var proximityCircle = L.circle(warehouse, { radius: radius }).addTo(map);

        document.querySelector('select[name="radius"]').addEventListener('change', function(e) {
            var newRadius = parseInt(e.target.value, 10);
            proximityCircle.setRadius(newRadius);
        });

        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(6);
            var lng = e.latlng.lng.toFixed(6);
            document.getElementById('delivery_lat').value = lat;
            document.getElementById('delivery_lng').value = lng;
            deliveryMarker.setLatLng([lat, lng]).bindPopup('Delivery').openPopup();
        });
    });
</script>