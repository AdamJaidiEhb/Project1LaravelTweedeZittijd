<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Nieuw nieuwsitem</h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Titel</label>
                <input name="title" value="{{ old('title') }}" class="mt-1 w-full border rounded p-2" required maxlength="255">
            </div>

            <div>
                <label class="block text-sm font-medium">Afbeelding (optioneel)</label>
                <input type="file" name="image" accept="image/*" class="mt-1 w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm font-medium">Inhoud</label>
                <textarea name="content" rows="8" class="mt-1 w-full border rounded p-2" required>{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Publicatiedatum (optioneel)</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="mt-1 w-full border rounded p-2">
                <p class="text-xs text-gray-500 mt-1">Leeg laten om nu te publiceren.</p>
            </div>

            {{-- Tags (many-to-many) --}}
            @isset($tags)
                <div>
                    <label class="block text-sm font-medium">Tags</label>
                    <select name="tags[]" multiple class="mt-1 w-full border rounded p-2">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ collect(old('tags', []))->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Meerdere selecteren met Ctrl/Cmd.</p>
                </div>
            @endisset

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>
    </div>
</x-app-layout>
