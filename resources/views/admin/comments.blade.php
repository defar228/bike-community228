<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Комментарии</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Автор</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Содержание</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($comments as $c)
                        <tr>
                            <td class="px-6 py-4">{{ $c->id }}</td>
                            <td class="px-6 py-4">{{ $c->user->name }}</td>
                            <td class="px-6 py-4">{{ Str::limit($c->content, 50) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $comments->links() }}
        </div>
    </div>
</x-app-layout>
