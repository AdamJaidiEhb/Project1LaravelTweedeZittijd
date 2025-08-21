<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">FAQ beheren</h1>
            <a href="{{ route('admin.faq.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nieuwe FAQ</a>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded shadow">
            <table class="w-full">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-3">Categorie</th>
                        <th class="p-3">Vraag</th>
                        <th class="p-3">Antwoord (kort)</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($faqs as $faq)
                    <tr class="border-b align-top">
                        <td class="p-3">{{ optional($faq->category)->name ?? '—' }}</td>
                        <td class="p-3">{{ $faq->question }}</td>
                        <td class="p-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 80) }}
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.faq.edit', $faq) }}" class="text-blue-600 underline">Bewerken</a>
                            <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}" class="inline"
                                  onsubmit="return confirm('Verwijderen?');">
                                @csrf @method('DELETE')
                                <button class="ml-3 text-red-600 underline">Verwijderen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-3" colspan="4">Geen FAQ’s gevonden.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="p-3">{{ $faqs->links() }}</div>
        </div>
    </div>
</x-app-layout>
