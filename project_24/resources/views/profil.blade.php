@extends('app')

@section('title', 'Profil')

@section('content')
    <div class="space-y-12">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-green-600 mb-4">Tentang Donasiku</h1>
                <p class="text-gray-600 leading-relaxed mb-4">
                    <strong>Donasiku</strong> adalah proyek inovasi digital yang dikembangkan untuk mempermudah masyarakat dalam menyalurkan bantuan kepada sesama secara transparan dan efisien. 
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Lahir dari kepedulian terhadap sesama, kami hadir untuk memastikan bahwa setiap bantuan yang diberikan dapat sampai ke tangan yang tepat melalui teknologi yang mudah digunakan oleh siapa saja.
                </p>
            </div>
            <div class="w-full md:w-1/3 bg-green-100 h-48 rounded-xl flex items-center justify-center">
                <span class="text-green-600 font-bold text-xl uppercase">Logo Donasiku</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Tim Pengembang</h2>
        
        <div class="flex flex-col items-center">
            <div class="w-32 h-32 bg-gray-200 rounded-full mb-4 border-4 border-green-500 overflow-hidden">
            </div>
            
            <div class="text-center">
                <h3 class="text-xl font-bold text-gray-800">Meyza Putri</h3>
                <p class="text-green-600 font-medium mb-2">Full Stack Developer</p>
                <p class="text-gray-500 text-sm max-w-md">
                    Mahasiswa Sistem Informasi yang berfokus pada pengembangan aplikasi web yang memberikan dampak sosial bagi masyarakat sekitar.
                </p>
            </div>

            <div class="flex space-x-4 mt-6">
                <span class="px-4 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold uppercase">Laravel</span>
                <span class="px-4 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold uppercase">Tailwind CSS</span>
                <span class="px-4 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold uppercase">MariaDB</span>
            </div>
        </div>
    </div>
</div>

@endsection
