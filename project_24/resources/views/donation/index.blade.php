@extends('app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Donasi</h1>
        <a href="{{ url('/donation/create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Donasi</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">Kampanye</th>
                <th class="border px-4 py-2">Nama Donatur</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Jumlah</th>
                <th class="border px-4 py-2">Pesan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $index => $donation)
            <tr>
                <td class="border px-4 py-2">{{ $index + 1 }}</td>
                <td class="border px-4 py-2">{{ $donation->campaign->title ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $donation->donor_name }}</td>
                <td class="border px-4 py-2">{{ $donation->donor_email }}</td>
                <td class="border px-4 py-2">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                <td class="border px-4 py-2">{{ $donation->message ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="border px-4 py-2 text-center">Belum ada donasi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection