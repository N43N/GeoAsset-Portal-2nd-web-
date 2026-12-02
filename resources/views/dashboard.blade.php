<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Operations Dashboard') }}
        </h2>
    </x-slot>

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

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">GeoAsset & Field Operations Portal</h3>
                    <p class="text-sm text-gray-500 mt-1">Monitor Nilai infrastructure pins, field inspections, service zones, and technician dispatches.</p>
                </div>
                <a href="{{ route('assets.index') }}"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm">
                    Open Asset Map
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
