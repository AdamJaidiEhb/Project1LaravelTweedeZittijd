<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Gebruikersbeheer</h1>
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nieuwe gebruiker</a>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded shadow">
            <table class="w-full">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-3">Naam</th>
                        <th class="p-3">Username</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Admin</th>
                        <th class="p-3">Verified</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $u)
                    <tr class="border-b">
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3">{{ $u->username ?? '—' }}</td>
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.users.toggle-admin', $u) }}">
                                @csrf @method('PATCH')
                                <button class="px-2 py-1 rounded {{ $u->is_admin ? 'bg-green-600 text-white' : 'bg-gray-200' }}">
                                    {{ $u->is_admin ? 'Admin' : 'Maak admin' }}
                                </button>
                            </form>
                        </td>
                        <td class="p-3">
                            {{ $u->email_verified_at ? 'Ja' : 'Nee' }}
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-blue-600 underline">Bewerken</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="p-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
