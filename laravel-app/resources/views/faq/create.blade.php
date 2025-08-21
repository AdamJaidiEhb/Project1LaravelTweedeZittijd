<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Nieuwe FAQ</h1>

        <form method="POST" action="{{ route('faq.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Categorie</label>
                <select name="faq_category_id" class="mt-1 w-full border rounded p-2">
                    @foreach(App\Models\FaqCategory::all() as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Vraag</label>
                <input type="text" name="question" value="{{ old('question') }}" class="mt-1 w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium">Antwoord</label>
                <textarea name="answer" rows="5" class="mt-1 w-full border rounded p-2" required>{{ old('answer') }}</textarea>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
            <a class="ml-2 text-gray-700 underline" href="{{ route('faq.index') }}">Annuleren</a>
        </form>
    </div>
</x-app-layout>
