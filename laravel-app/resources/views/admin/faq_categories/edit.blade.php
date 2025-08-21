<x-app-layout>
    <div class="max-w-md mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Categorie bewerken</h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.faq-categories.update', $category) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium">Naam</label>
                <input name="name" value="{{ old('name', $category->name) }}" class="mt-1 w-full border rounded p-2" required maxlength="100">
            </div>
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>
    </div>
</x-app-layout>
