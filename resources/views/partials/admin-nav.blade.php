<aside class="w-64 bg-white shadow-md flex flex-col">
    <div class="p-4 border-b flex items-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 rounded mr-2">
        <span class="font-bold text-lg text-gray-700">ATASI Admin</span>
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
           class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->is('admin/dashboard') ? 'bg-gray-200 font-semibold' : 'text-gray-700' }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('admin.anggota') }}"
           class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->is('admin/anggota*') ? 'bg-gray-200 font-semibold' : 'text-gray-700' }}">
            👥 Data Anggota
        </a>

        <a href="{{ route('admin.password.edit') }}"
           class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->is('admin/password*') ? 'bg-gray-200 font-semibold' : 'text-gray-700' }}">
            🔒 Edit Password
        </a>
    </nav>

    <div class="border-t p-4 text-sm text-gray-500">
        &copy; {{ date('Y') }} ATASI
    </div>
</aside>
