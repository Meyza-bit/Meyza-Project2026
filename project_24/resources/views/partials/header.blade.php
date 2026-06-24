<header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center p-4"> <div class="text-xl font-bold text-green-600"> Donasiku
        </div>

        <nav class="space-x-6">
            <a href="/" class="text-gray-700 hover:text-green-600">Home</a>
            <a href="/Profil" class="text-gray-700 hover:text-green-600">Profil</a>
            <a href="/Kontak" class="text-gray-700 hover:text-green-600">Kontak</a>
            <a href="{{ route('documentation_files.index') }}" class="text-gray-700 hover:text-green-600">Dokumentasi</a>
        </nav>
        <a href="/donation/create" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-400">Donasi Sekarang</a>
    </div> </header>
