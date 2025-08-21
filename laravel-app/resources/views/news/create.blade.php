<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Nieuw nieuwsitem</h1>

        <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Titel</label>
                <input type="text" name="title" value="{{ old('title') }}" class="mt-1 w-full border rounded p-2" required>
                @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Afbeelding</label>
                <input type="file" name="image" accept="image/*" class="mt-1 w-full border rounded p-2">
                @error('image') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Publicatiedatum</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="mt-1 w-full border rounded p-2">
                @error('published_at') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Content</label>
                <textarea name="content" rows="8" class="mt-1 w-full border rounded p-2" required>{{ old('content') }}</textarea>
                @error('content') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
            <a class="ml-2 text-gray-700 underline" href="{{ route('news.index') }}">Annuleren</a>
        </form>
    </div>
</x-app-layout>
