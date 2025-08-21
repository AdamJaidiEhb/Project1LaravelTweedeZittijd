<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <h1 class="text-3xl font-bold">{{ $news->title }}</h1>
        <p class="text-sm text-gray-500">
            Gepubliceerd: {{ optional($news->published_at ?? $news->created_at)->format('d-m-Y H:i') }}
            — door {{ $news->author?->name ?? 'Admin' }}
        </p>

        @if($news->image)
            <img src="{{ Storage::url($news->image) }}" alt="" class="my-4 rounded">
        @endif

        <div class="prose max-w-none">
            {!! nl2br(e($news->content)) !!}
        </div>

        @auth
            @if(auth()->user()->is_admin)
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('news.edit', $news) }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Bewerken</a>
                    <form method="POST" action="{{ route('news.destroy', $news) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 text-white rounded" onclick="return confirm('Verwijderen?')">Verwijderen</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</x-app-layout>
