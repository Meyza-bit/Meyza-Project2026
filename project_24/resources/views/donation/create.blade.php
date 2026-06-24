@extends('app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Tambah Donasi</h1>

    <form action="{{ url('/donation') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Kampanye</label>
            <select name="campaign_id" class="w-full border px-3 py-2 rounded">
                <option value="">-- Pilih Kampanye --</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}">{{ $campaign->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Nama Donatur</label>
            <input type="text" name="donor_name" class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="donor_email" class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Jumlah Donasi</label>
            <input type="number" name="amount" class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Pesan</label>
            <textarea name="message" class="w-full border px-3 py-2 rounded" rows="3"></textarea>
        </div>

        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Kirim Donasi</button>
    </form>
</div>
@endsection