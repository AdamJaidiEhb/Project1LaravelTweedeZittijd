<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Profiel bewerken</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium">Gebruikersnaam (voor publieke URL)</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}"
                       class="mt-1 w-full border rounded p-2" placeholder="bv. luffy_01">
                @error('username') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Verjaardag</label>
                <input type="date" name="birthday" value="{{ old('birthday', optional($user->birthday)->format('Y-m-d')) }}"
                       class="mt-1 w-full border rounded p-2">
                @error('birthday') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Over mij</label>
                <textarea name="about_me" rows="5" class="mt-1 w-full border rounded p-2"
                          placeholder="Vertel iets over jezelf...">{{ old('about_me', $user->about_me) }}</textarea>
                @error('about_me') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Profielfoto</label>
                @if($user->profile_picture)
                    <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Profile" class="w-24 h-24 rounded-full object-cover mb-2">
                @endif
                <input type="file" name="profile_picture" accept="image/*" class="mt-1 w-full border rounded p-2">
                @error('profile_picture') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Opslaan</button>
        </form>

        @if($user->username)
            <p class="mt-6 text-sm">
                Publiek profiel: 
                <a class="text-blue-600 underline" href="{{ route('profile.show', $user->username) }}">
                    /profile/{{ $user->username }}
                </a>
            </p>
        @endif
    </div>
</x-app-layout>
