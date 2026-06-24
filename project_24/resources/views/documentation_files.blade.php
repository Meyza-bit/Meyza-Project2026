@extends('app')

@section('title', 'Documentation')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dokumentasi</h1>
            <p class="text-sm text-gray-600">Unggah dan kelola file dokumentasi kegiatan.</p>
        </div>
        <span class="text-sm text-gray-500">{{ $files->count() }} file tersimpan</span>
    </div>

    @if (session('success'))
        <div class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Upload belum berhasil.</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('documentation_files.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded p-5">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Nama Dokumen/Gambar</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500"
                    placeholder="Contoh: Dokumentasi kegiatan"
                    required
                >
            </div>
            <div>
                <label for="attachment" class="block text-sm font-medium text-gray-700">File</label>
                <input
                    type="file"
                    name="attachment"
                    id="attachment"
                    class="mt-1 block w-full rounded border border-gray-300 text-sm file:mr-4 file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100"
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                    required
                >
                <p class="mt-1 text-xs text-gray-500">Format: PDF, DOC, DOCX, JPG, JPEG, PNG. Maksimal 10 MB.</p>
            </div>
        </div>
        <div class="mt-5 flex justify-end">
            <button type="submit" class="rounded bg-green-500 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-green-600">
                Upload File
            </button>
        </div>
    </form>

    <div class="overflow-hidden rounded bg-white shadow">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Daftar File</h2>
        </div>

        @if ($files->isEmpty())
            <div class="px-5 py-10 text-center text-sm text-gray-500">
                Belum ada file dokumentasi yang diunggah.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100 text-left text-sm text-gray-700">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Tipe</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach ($files as $file)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-gray-900">{{ $file->title }}</div>
                                    <div class="mt-1 max-w-md truncate text-xs text-gray-500">{{ $file->file_path }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold uppercase text-gray-700">
                                        {{ $file->file_type }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-gray-600">
                                    {{ $file->created_at?->format('d M Y H:i') }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="text-sm font-semibold text-green-600 hover:text-green-700">
                                        Buka
                                    </a>
                                    <form action="{{ route('documentation_files.destroy', $file) }}" method="POST" class="ml-3 inline" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @php
        $imageFiles = $files->filter(fn ($file) => in_array($file->file_type, ['jpg', 'jpeg', 'png']));
    @endphp

    <div class="overflow-hidden rounded bg-white shadow">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Preview Gambar</h2>
        </div>

        @if ($imageFiles->isEmpty())
            <div class="px-5 py-10 text-center text-sm text-gray-500">
                Belum ada gambar yang diunggah.
            </div>
        @else
            <div class="grid gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($imageFiles as $file)
                    <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="block overflow-hidden rounded border border-gray-200 bg-white hover:border-green-300 hover:shadow">
                        <img
                            src="{{ asset('storage/' . $file->file_path) }}"
                            alt="{{ $file->title }}"
                            class="h-48 w-full object-cover"
                        >
                        <div class="px-4 py-3">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ $file->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection
