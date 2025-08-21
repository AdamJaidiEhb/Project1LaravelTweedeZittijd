<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">FAQ</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        @foreach($categories as $category)
            <section class="mb-6">
                <h2 class="text-xl font-semibold mb-2">{{ $category->name }}</h2>
                <ul class="list-disc pl-5">
                    @forelse($category->faqs as $faq)
                        <li class="mb-2">
                            <strong>{{ $faq->question }}</strong><br>
                            {{ $faq->answer }}
                        </li>
                    @empty
                        <li>Geen vragen in deze categorie.</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
</x-app-layout>
