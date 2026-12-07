<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('dashboard') }}" class="flex gap-2">
                    <input
                        type="text"
                        name="place"
                        value="{{ request('place') }}"
                        placeholder="City name (e.g. Dijon)"
                        class="border-gray-300 rounded-md flex-1"
                        required
                    >
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">
                        Search
                    </button>
                </form>
                @error('place')
                    <p class="text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            @if ($notFound)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-red-600">
                    City not found. Try the full city name.
                </div>
            @endif

            @if ($place && $current)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold">{{ $place['name'] }}</h3>
                    <p class="text-4xl">{{ (int) round($current['main']['temp']) }}{{ $symbol }}</p>
                    <p>{{ ucfirst($current['weather'][0]['description']) }}</p>
                    <p class="text-gray-600">
                        Feels like {{ (int) round($current['main']['feels_like']) }}{{ $symbol }}
                        · Humidity {{ $current['main']['humidity'] }}%
                    </p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Forecast</h3>
                    <table class="w-full text-left">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Temperature</th>
                                <th>Conditions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($forecast['list'] as $entry)
                                <tr>
                                    <td>{{ $entry['dt_txt'] }}</td>
                                    <td>{{ (int) round($entry['main']['temp']) }}{{ $symbol }}</td>
                                    <td>{{ ucfirst($entry['weather'][0]['description']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>