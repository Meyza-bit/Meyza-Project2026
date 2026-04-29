@extends('app')

@section('title', 'Kontak')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-bold text-green-600">Hubungi Kami</h1>
    <p class="text-gray-500">Ada pertanyaan? Kami siap membantu kamu.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-10">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Informasi Kantor</h2>
        
        <div class="space-y-6">
            <div class="flex items-start">
                <span class="text-2xl mr-4">📍</span>
                <div>
                    <h3 class="font-bold">Alamat</h3>
                    <p class="text-gray-600 text-sm">Jl. Jendral Ahmad Yani 2, Pontianak,<br>Kalimantan Barat, Indonesia.</p>
                </div>
            </div>

            <div class="flex items-start">
                <span class="text-2xl mr-4">📞</span>
                <div>
                    <h3 class="font-bold">Telepon / WA</h3>
                    <p class="text-gray-600 text-sm">+62 754-543-687</p>
                </div>
            </div>

            <div class="flex items-start">
                <span class="text-2xl mr-4">✉️</span>
                <div>
                    <h3 class="font-bold">Email</h3>
                    <p class="text-gray-600 text-sm">donasimu.kebahagian.mereka@donasiku.com</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Kirim Pesan</h2>
        <form action="#" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none transition" placeholder="Masukkan nama kamu...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                <textarea rows="4" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none transition" placeholder="Apa yang bisa kami bantu?"></textarea>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition">
                Kirim Sekarang
            </button>
        </form>
    </div>
</div>
@endsection