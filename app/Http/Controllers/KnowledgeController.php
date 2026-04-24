<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KnowledgeController extends Controller
{
    public function index()
    {
        $knowledge = DB::table('knowledge')->get();
        return view('knowledge', ['knowledge' => $knowledge]);
    }

    public function destroy($id)
    {
        DB::table('knowledge')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string',
            'isi'      => 'required|string',
        ]);

        // Buat nama file dari judul
        $filename = Str::slug($request->judul) . '_' . time() . '.txt';

        // Path ke folder documents
        $folderPath = 'C:/xampp/htdocs/chatbot_kms_vector/documents/';

        // Buat folder jika belum ada
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        // Isi konten file
        $content  = "Judul: {$request->judul}\n";
        $content .= "Kategori: {$request->kategori}\n";
        $content .= "Tanggal: " . now() . "\n";
        $content .= "---\n";
        $content .= $request->isi;

        // Simpan file
        try {
            file_put_contents($folderPath . $filename, $content);
        } catch (\Exception $e) {
            return redirect('/knowledge')->with('error', 'Gagal menyimpan file: ' . $e->getMessage());
        }

        return redirect('/knowledge')->with('success', 'Knowledge berhasil disimpan!');
    }
}