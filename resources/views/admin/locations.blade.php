<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Локации</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Название</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Тип</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($locations as $l)
                        <tr>
                            <td class="px-6 py-4">{{ $l->id }}</td>
                            <td class="px-6 py-4"><a href="{{ route('locations.show', $l) }}" class="text-emerald-600 hover:underline">{{ $l->name }}</a></td>
                            <td class="px-6 py-4">{{ $l->type }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $locations->links() }}
        </div>
    </div>
</x-app-layout>
