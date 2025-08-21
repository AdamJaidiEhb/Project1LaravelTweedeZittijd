<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <ul class="list-disc pl-5 space-y-2">
            <li><a href="{{ route('admin.news.index') }}" class="text-blue-600 underline">Beheer nieuwsitems</a></li>
            <li><a href="{{ route('admin.faq.index') }}" class="text-blue-600 underline">Beheer FAQ</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="text-blue-600 underline">Beheer gebruikers</a></li>
        </ul>
    </div>
</x-app-layout>
