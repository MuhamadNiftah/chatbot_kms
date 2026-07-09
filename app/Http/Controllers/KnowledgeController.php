<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class KnowledgeController extends Controller
{
    public function index()
    {
        $knowledge = DB::table('knowledge')->get();
        $documents = DB::table('documents')->get();
        return view('knowledge', ['knowledge' => $knowledge, 'documents' => $documents]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string',
            'isi'      => 'required|string',
        ]);

        $filename   = Str::slug($request->judul) . '_' . time() . '.txt';
        $folderPath = 'C:\\xampp\\htdocs\\chatbot_kms_vector\\documents\\';

        if (!is_dir($folderPath)) {
            @mkdir($folderPath, 0777, true);
        }

        $filePath = $folderPath . $filename;
        $content  = "Judul: {$request->judul}\n";
        $content .= "Kategori: {$request->kategori}\n";
        $content .= "Tanggal: " . now() . "\n";
        $content .= "---\n";
        $content .= $request->isi;

        try {
            file_put_contents($filePath, $content);

            DB::table('knowledge')->insert([
                'judul'      => $request->judul,
                'kategori'   => $request->kategori,
                'isi'        => $request->isi,
                'file_path'  => $filePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            try {
                $apiUrl = env('CHATBOT_API_URL', 'http://127.0.0.1:8002');
                Http::timeout(5)->post("{$apiUrl}/add-knowledge", [
                    'title'    => $request->judul,
                    'content'  => $content,
                    'category' => $request->kategori,
                ]);
            } catch (\Exception $e) {
                // Abaikan jika python api error atau offline
            }

            return redirect('/knowledge')->with('success', 'Pengetahuan teks berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect('/knowledge')->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string',
            'isi'      => 'required|string',
        ]);

        $knowledge = DB::table('knowledge')->where('id', $id)->first();
        if (!$knowledge) {
            return redirect('/knowledge')->with('error', 'Data tidak ditemukan.');
        }

        $content  = "Judul: {$request->judul}\n";
        $content .= "Kategori: {$request->kategori}\n";
        $content .= "Tanggal: " . now() . "\n";
        $content .= "---\n";
        $content .= $request->isi;

        try {
            if (file_exists($knowledge->file_path)) {
                file_put_contents($knowledge->file_path, $content);
            }

            DB::table('knowledge')->where('id', $id)->update([
                'judul'      => $request->judul,
                'kategori'   => $request->kategori,
                'isi'        => $request->isi,
                'updated_at' => now(),
            ]);

            return redirect('/knowledge')->with('success', 'Pengetahuan teks berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect('/knowledge')->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $knowledge = DB::table('knowledge')->where('id', $id)->first();
        if ($knowledge) {
            if (file_exists($knowledge->file_path)) {
                unlink($knowledge->file_path);
            }
            DB::table('knowledge')->where('id', $id)->delete();
        }
        return response()->json(['success' => true]);
    }

    public function destroyDocument($id)
    {
        $document = DB::table('documents')->where('id', $id)->first();
        if ($document) {
            if (file_exists($document->file_path)) {
                unlink($document->file_path);
            }
            DB::table('documents')->where('id', $id)->delete();
        }
        return response()->json(['success' => true]);
    }
}