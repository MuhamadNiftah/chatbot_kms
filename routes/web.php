<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonitoringController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    return back()
        ->withInput($request->only('email'))
        ->with('error', 'Email atau password salah.');
})->middleware('guest');

/*
|--------------------------------------------------------------------------
| Public Pages (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/chatbot', fn() => view('chatbot'));

/*
|--------------------------------------------------------------------------
| API — dipanggil dari FastAPI (tanpa CSRF)
|--------------------------------------------------------------------------
*/
Route::post('/api/chat-log', function (Request $request) {
    DB::table('chat_logs')->insert([
        'pertanyaan' => $request->pertanyaan,
        'jawaban'    => $request->jawaban,
        'sumber'     => $request->sumber ?? '',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['status' => 'ok']);
});

/*
|--------------------------------------------------------------------------
| API — Simpan chat ke database ai_chat (dari chatbot frontend)
|--------------------------------------------------------------------------
*/
Route::post('/api/save-chat', function (Request $request) {
    DB::connection('ai_chat')->table('chat_history')->insert([
        'question'   => $request->pertanyaan ?? '',
        'answer'     => $request->jawaban ?? '',
        'timestamp'  => now(),
    ]);
    return response()->json(['status' => 'success', 'message' => 'Chat saved']);
})->withoutMiddleware(['VerifyCsrfToken']);

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Dashboard & Pages (protected)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',  [DashboardController::class, 'index']);
    Route::get('/upload',     fn() => view('upload'));
    Route::get('/update',     fn() => view('update'));
    Route::get('/monitoring', [MonitoringController::class, 'index']);

    // ── Knowledge Base ──
    Route::get('/knowledge', [KnowledgeController::class, 'index']);

    Route::post('/knowledge/store', function (Request $request) {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string',
            'isi'      => 'required|string',
        ]);

        $filename   = Str::slug($request->judul) . '_' . time() . '.txt';
        $folderPath = 'C:\\xampp\\htdocs\\chatbot_kms_vector\\documents\\';

        if (!is_dir($folderPath)) {
            if (!@mkdir($folderPath, 0777, true)) {
                return redirect('/update')->with('error', 'Gagal membuat folder: ' . $folderPath);
            }
        }

        $filePath = $folderPath . $filename;
        $content  = "Judul: {$request->judul}\n";
        $content .= "Kategori: {$request->kategori}\n";
        $content .= "Tanggal: " . now() . "\n";
        $content .= "---\n";
        $content .= $request->isi;

        try {
            if (!file_put_contents($filePath, $content)) {
                return redirect('/update')->with('error', 'Gagal menyimpan file ke folder.');
            }

            DB::table('knowledge')->insert([
                'judul'      => $request->judul,
                'kategori'   => $request->kategori,
                'isi'        => $request->isi,
                'file_path'  => $filePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect('/update')->with('success', 'Pengetahuan berhasil disimpan ke database dan file!');
        } catch (\Exception $e) {
            return redirect('/update')->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    });

    Route::delete('/knowledge/{id}', [KnowledgeController::class, 'destroy']);

    // ── Upload PDF ──
    Route::post('/upload', function (Request $request) {
        $request->validate([
            'nama_dokumen' => 'required',
            'file'         => 'required|mimes:pdf|max:2048',
        ]);

        $file       = $request->file('file');
        $namaFile   = time() . '_' . $file->getClientOriginalName();
        $destFolder = 'C:\\xampp\\htdocs\\chatbot_kms_vector\\documents';

        if (!is_dir($destFolder)) {
            @mkdir($destFolder, 0777, true);
        }

        $file->move($destFolder, $namaFile);
        $fullPath = $destFolder . '\\' . $namaFile;

        DB::table('documents')->insert([
            'nama_dokumen' => $request->nama_dokumen,
            'file_path'    => $fullPath,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return back()->with('success', '✅ Upload berhasil! File disimpan ke: ' . $fullPath);
    });
});