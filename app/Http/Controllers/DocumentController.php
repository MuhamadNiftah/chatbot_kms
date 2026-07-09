<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required',
            'file' => 'required|extensions:pdf,docx,doc,xlsx,xls,txt,csv,jpg,jpeg,png,bmp|max:10240'
        ]);

        // simpan file ke storage
        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        // simpan ke database
        DB::table('documents')->insert([
            'nama_dokumen' => $request->nama_dokumen,
            'file_path' => $path,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Dokumen berhasil diupload!');
    }
}