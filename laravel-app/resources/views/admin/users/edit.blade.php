<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Gebruiker bewerken</h1>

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

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium">Naam</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Username (publiek)</label>
                <input name="username" value="{{ old('username', $user->username) }}" class="mt-1 w-full border rounded p-2" placeholder="optioneel">
            </div>

            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Nieuw wachtwoord (optioneel)</label>
                <input type="password" name="password" class="mt-1 w-full border rounded p-2" minlength="8" placeholder="laat leeg om niet te wijzigen">
            </div>

            <div class="flex items-center space-x-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_admin" value="1" class="mr-2" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                    <span>Admin</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="verified" value="1" class="mr-2" {{ old('verified', (bool)$user->email_verified_at) ? 'checked' : '' }}>
                    <span>Email verified</span>
                </label>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>
    </div>
</x-app-layout>
