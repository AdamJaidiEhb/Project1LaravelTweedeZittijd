<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">FAQ Categorieën</h1>
            <a href="{{ route('admin.faq-categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nieuwe categorie</a>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded shadow">
            <table class="w-full">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-3">Naam</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($categories as $c)
                    <tr class="border-b">
                        <td class="p-3">{{ $c->name }}</td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.faq-categories.edit', $c) }}" class="text-blue-600 underline">Bewerken</a>
                            <form method="POST" action="{{ route('admin.faq-categories.destroy', $c) }}" class="inline"
                                  onsubmit="return confirm('Verwijderen?');">
                                @csrf @method('DELETE')
                                <button class="ml-3 text-red-600 underline">Verwijderen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-3">Geen categorieën</td><td></td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="p-3">{{ $categories->links() }}</div>
        </div>
    </div>
</x-app-layout>
