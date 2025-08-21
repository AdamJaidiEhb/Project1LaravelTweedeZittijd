<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">FAQ bewerken</h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.faq.update', $faq) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium">Categorie</label>
                <select name="faq_category_id" class="mt-1 w-full border rounded p-2" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('faq_category_id', $faq->faq_category_id)==$cat->id?'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Vraag</label>
                <input name="question" value="{{ old('question', $faq->question) }}" class="mt-1 w-full border rounded p-2" required maxlength="255">
            </div>

            <div>
                <label class="block text-sm font-medium">Antwoord</label>
                <textarea name="answer" rows="6" class="mt-1 w-full border rounded p-2" required>{{ old('answer', $faq->answer) }}</textarea>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>
    </div>
</x-app-layout>
