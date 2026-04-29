@extends('app')

@section('title', 'Home')

@section('content')
    <div class="text-center py-12 bg-green-50 rounded-lg mb-10">
        <h1 class="text-4xl font-bold text-green-600 mb-2">Selamat Datang di Donasiku</h1>
        <p class="text-gray-600">Mari berbagi kebaikan dan bantu sesama melalui donasi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-green-500">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full mr-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="Value-15"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Visi Kami</h2>
            </div>
            <p class="text-gray-600 leading-relaxed">
                Menjadi platform donasi yang paling transparan, aman, dan terpercaya di Indonesia untuk menginspirasi semangat gotong royong di era digital.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-green-500">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full mr-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Misi Kami</h2>
            </div>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <span class="text-green-500 mr-2"></span>
                    Menyediakan sistem donasi yang mudah diakses oleh siapa saja.
                </li>
                <li class="flex items-start">
                    <span class="text-green-500 mr-2"></span>
                    Memastikan penyaluran bantuan tepat sasaran kepada masyarakat.
                </li>
                <li class="flex items-start">
                    <span class="text-green-500 mr-2"></span>
                    Mendorong transparansi laporan keuangan donasi kepada para donatur.
                </li>
            </ul>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center my-10">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-3xl font-bold text-green-600">50+</h3>
            <p class="text-gray-500">Kampanye Aktif</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-3xl font-bold text-green-600">Rp 150JT+</h3>
        <p class="text-gray-500">Total Terkumpul</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-3xl font-bold text-green-600">1.200+</h3>
        <p class="text-gray-500">Donatur Baik</p>
    </div>
</div>

@endsection