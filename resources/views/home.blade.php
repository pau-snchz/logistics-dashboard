<x-layout>
    <div class="grid grid-cols-1 md:grid-cols-2 text-white">
        <div class="flex flex-col justify-center items-center gap-5">
            <h1 class="text-3xl font-bold text-center text-white text-shadow-gray">
                AI-POWERED PROXIMITY ALERTS FOR WAREHOUSE DELIVERIES
            </h1>
            <div class="bg-gradient-to-r from-gray-700 via-gray-800 to-gray-900 px-5 py-2 rounded-xl shadow-lg transition duration-200 hover:shadow-white/10 hover:from-gray-800 hover:via-gray-900 hover:to-black">
                <a href="{{ route('dashboard.form') }}" class="text-white font-bold">
                    Check Proximity!
                </a>
            </div>
        </div>
        <img src="images/warehouse-logistics.png" alt="Warehouse Logistics" class="w-full h-auto">
    </div>
</x-layout>