<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Nieuwsitem bewerken</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium">Titel</label>
                <input name="title" value="{{ old('title', $news->title) }}" class="mt-1 w-full border rounded p-2" required maxlength="255">
            </div>

            <div>
                <label class="block text-sm font-medium">Huidige afbeelding</label>
                @if($news->image)
                    <img src="{{ asset('storage/'.$news->image) }}" class="w-32 h-20 object-cover rounded border mb-2">
                @else
                    <div class="text-gray-500 mb-2">Geen</div>
                @endif
                <input type="file" name="image" accept="image/*" class="mt-1 w-full border rounded p-2">
                <p class="text-xs text-gray-500 mt-1">Laat leeg om huidige te behouden.</p>
            </div>

            <div>
                <label class="block text-sm font-medium">Inhoud</label>
                <textarea name="content" rows="8" class="mt-1 w-full border rounded p-2" required>{{ old('content', $news->content) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Publicatiedatum</label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"
                       class="mt-1 w-full border rounded p-2">
            </div>

            {{-- Tags (many-to-many) --}}
            @php
                $selected = old('tags', $news->tags->pluck('id')->all());
            @endphp
            @isset($tags)
                <div>
                    <label class="block text-sm font-medium">Tags</label>
                    <select name="tags[]" multiple class="mt-1 w-full border rounded p-2">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, $selected) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endisset

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>
    </div>
</x-app-layout>
