<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Laatste nieuwtjes</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        @auth
    @if(auth()->user()->is_admin)
        <a href="{{ route('news.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
            Nieuw item
        </a>
    @endif
@endauth


        @forelse($news as $item)
            <article class="mb-6 border rounded p-4">
                <h2 class="text-xl font-semibold">
                    <a class="text-blue-700 underline" href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                </h2>
                <p class="text-sm text-gray-500">
                    Gepubliceerd: {{ optional($item->published_at ?? $item->created_at)->format('d-m-Y H:i') }}
                    — door {{ $item->author?->name ?? 'Admin' }}
                </p>

                @if($item->image)
                    <img src="{{ Storage::url($item->image) }}" alt="" class="mt-3 max-h-64 rounded object-cover">
                @endif

                <p class="mt-3 text-gray-800 line-clamp-3">
                    {{ Str::limit(strip_tags($item->content), 200) }}
                </p>
                <a href="{{ route('news.show', $item) }}" class="text-blue-600 underline mt-2 inline-block">Lees meer</a>
            </article>
        @empty
            <p>Er zijn nog geen nieuwsitems.</p>
        @endforelse

        <div class="mt-6">
            {{ $news->links() }}
        </div>
    </div>
</x-app-layout>
