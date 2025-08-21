<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Nieuwe gebruiker</h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Naam</label>
                <input name="name" value="{{ old('name') }}" class="mt-1 w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Username (publiek)</label>
                <input name="username" value="{{ old('username') }}" class="mt-1 w-full border rounded p-2" placeholder="optioneel">
            </div>

            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Wachtwoord</label>
                <input type="password" name="password" class="mt-1 w-full border rounded p-2" required minlength="8">
            </div>

            <div class="flex items-center space-x-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_admin" value="1" class="mr-2">
                    <span>Maak admin</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="verified" value="1" class="mr-2">
                    <span>Email verified</span>
                </label>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Aanmaken</button>
        </form>
    </div>
</x-app-layout>
