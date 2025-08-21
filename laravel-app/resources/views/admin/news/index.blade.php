<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Nieuws beheren</h1>
            <a href="{{ route('admin.news.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nieuw nieuwsitem</a>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-3">Titel</th>
                        <th class="p-3">Afbeelding</th>
                        <th class="p-3">Publicatiedatum</th>
                        <th class="p-3">Auteur</th>
                        <th class="p-3">Tags</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($news as $item)
                    <tr class="border-b align-top">
                        <td class="p-3">
                            <div class="font-semibold">{{ $item->title }}</div>
                            <div class="text-sm text-gray-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 80) }}
                            </div>
                        </td>
                        <td class="p-3">
                            @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" alt="" class="w-24 h-16 object-cover rounded border">
                            @else
                                —
                            @endif
                        </td>
                        <td class="p-3">
                            {{ optional($item->published_at)->format('d-m-Y H:i') ?? '—' }}
                        </td>
                        <td class="p-3">
                            {{ optional($item->author)->name ?? '—' }}
                        </td>
                        <td class="p-3">
                            @if($item->tags && $item->tags->count())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($item->tags as $tag)
                                        <span class="px-2 py-0.5 text-xs rounded bg-gray-200">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                —
                            @endif
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.news.edit', $item) }}" class="text-blue-600 underline">Bewerken</a>
                            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="inline"
                                  onsubmit="return confirm('Verwijderen?');">
                                @csrf @method('DELETE')
                                <button class="ml-3 text-red-600 underline">Verwijderen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-3" colspan="6">Geen nieuws gevonden.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="p-3">{{ $news->links() }}</div>
        </div>
    </div>
</x-app-layout>
