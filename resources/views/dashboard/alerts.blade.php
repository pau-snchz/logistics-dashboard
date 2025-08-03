<x-layout>
    <div class="bg-white p-10 rounded-xl">
        @if (!empty($data) && isset($data['within_range']) && isset($data['distance']))
            @if ($data['within_range'])
                <p style="color: green;"> Delivery is within {{ $data['distance'] }} meters!</p>
            @else
                <p style="color: red;"> Delivery is {{ $data['distance'] }} meters away.</p>
            @endif
        @else
            <p style="color: orange;">Unable to determine proximity. Please check your input or try again later.</p>
        @endif
    </div>
</x-layout>