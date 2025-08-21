<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="flex items-center space-x-6 mb-6">
            {{-- Profielfoto --}}
            @if($user->profile_picture)
                <img src="{{ asset('storage/'.$user->profile_picture) }}" 
                     alt="Profile" 
                     class="w-28 h-28 rounded-full object-cover border">
            @else
                <div class="w-28 h-28 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                    Geen foto
                </div>
            @endif

            {{-- Naam + username --}}
            <div>
                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                @if($user->username)
                    <p class="text-gray-600">@ {{ $user->username }}</p>
                @endif
            </div>
        </div>

        {{-- Over mij --}}
        @if($user->about_me)
            <div class="mb-6">
                <h2 class="text-lg font-semibold">Over mij</h2>
                <p class="text-gray-700 mt-1">{{ $user->about_me }}</p>
            </div>
        @endif

        {{-- Verjaardag --}}
        @if($user->birthday)
            <div class="mb-6">
                <h2 class="text-lg font-semibold">Verjaardag</h2>
                <p class="text-gray-700 mt-1">
                    {{ \Carbon\Carbon::parse($user->birthday)->format('d F Y') }}
                </p>
            </div>
        @endif

        {{-- Alleen voor eigenaar: link om te bewerken --}}
        @auth
            @if(Auth::id() === $user->id)
                <a href="{{ route('profile.edit') }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded">
                   Profiel bewerken
                </a>
            @endif
        @endauth
    </div>
</x-app-layout>
