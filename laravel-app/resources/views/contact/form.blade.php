<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Contact</h1>

        @if (session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label class="block text-sm font-medium" for="name">Naam</label>
                <input id="name" name="name" value="{{ old('name') }}"
                       class="mt-1 w-full border rounded p-2" required minlength="2" maxlength="255" />
            </div>

            <div>
                <label class="block text-sm font-medium" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="mt-1 w-full border rounded p-2" required maxlength="255" />
            </div>

            <div>
                <label class="block text-sm font-medium" for="message">Bericht</label>
                <textarea id="message" name="message" rows="6"
                          class="mt-1 w-full border rounded p-2" required>{{ old('message') }}</textarea>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Versturen</button>
        </form>
    </div>
</x-app-layout>
