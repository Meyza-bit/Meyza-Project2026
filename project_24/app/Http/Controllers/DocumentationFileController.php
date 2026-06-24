<?php

namespace App\Http\Controllers;

use App\Models\DocumentaionFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationFileController extends Controller
{
    //
    public function index()
    {
        $files = DocumentaionFile::latest()->get();
        return view('documentation_files', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
        ]);

        $file = $request->file('attachment');
        $extension = strtolower($file->getClientOriginalExtension());
        $folder = in_array($extension, ['jpg', 'jpeg', 'png']) ? 'images' : 'documents';
        $path = $file->store($folder, 'public');

        DocumentaionFile::create([
            'title' => $request->input('title'),
            'file_path' => $path,
            'file_type' => $extension,
        ]);

        return redirect()->back()->with('success', 'File berhasil diunggah.');
    }

    public function destroy(DocumentaionFile $documentationFile)
    {
        Storage::disk('public')->delete($documentationFile->file_path);
        $documentationFile->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }
}
