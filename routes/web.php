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
        'pertanyaan' => $request->question ?? '',
        'jawaban'    => $request->answer ?? '',
        'sumber'     => '',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['status' => 'success', 'message' => 'Chat saved']);
});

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
| API Proxy Bridge untuk Bypass Firewall Port cPanel
|--------------------------------------------------------------------------
*/
Route::post('/proxy/chat', function (Request $request) {
    $apiUrl = env('CHATBOT_API_URL', 'http://127.0.0.1:8002');
    $response = Illuminate\Support\Facades\Http::timeout(60)
        ->post("{$apiUrl}/chat", $request->all());
    return response()->json($response->json(), $response->status());
});

Route::get('/proxy/llm', function () {
    $apiUrl = env('CHATBOT_API_URL', 'http://127.0.0.1:8002');
    $response = Illuminate\Support\Facades\Http::timeout(10)
        ->get("{$apiUrl}/llm");
    return response()->json($response->json(), $response->status());
});

/*
|--------------------------------------------------------------------------
| Dashboard & Pages (protected)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',  [DashboardController::class, 'index']);
    Route::get('/monitoring', [MonitoringController::class, 'index']);

    // ── Knowledge Base ──
    Route::get('/knowledge', [KnowledgeController::class, 'index']);
    Route::post('/knowledge/store', [KnowledgeController::class, 'store']);
    Route::post('/knowledge/update/{id}', [KnowledgeController::class, 'update']);
    Route::delete('/knowledge/{id}', [KnowledgeController::class, 'destroy']);
    Route::delete('/documents/{id}', [KnowledgeController::class, 'destroyDocument']);

    // ── Upload Multi-Dokumen ──
    Route::post('/upload', function (Request $request) {
        $request->validate([
            'nama_dokumen' => 'required',
            'files'        => 'required|array',
            'files.*'      => 'extensions:pdf,docx,doc,xlsx,xls,txt,csv,jpg,jpeg,png,bmp|max:10240',
        ]);

        $files = $request->file('files');
        $successCount = 0;
        $errors = [];
        
        foreach ($files as $file) {
            try {
                // 1. Kirim file ke FastAPI untuk diproses LANGSUNG
                $apiUrl = env('CHATBOT_API_URL', 'http://127.0.0.1:8002');
                $response = Illuminate\Support\Facades\Http::timeout(120)->attach(
                    'file', 
                    file_get_contents($file->getRealPath()), 
                    $file->getClientOriginalName()
                )->post("{$apiUrl}/upload-document");

                if ($response->successful()) {
                    $data = $response->json();
                    $fullPath = $data['file_path'] ?? 'C:\\xampp\\htdocs\\chatbot_kms_vector\\documents\\' . $file->getClientOriginalName();

                    // 2. Simpan record ke database
                    DB::table('documents')->insert([
                        'nama_dokumen' => $request->nama_dokumen . " (" . $file->getClientOriginalName() . ")",
                        'file_path'    => $fullPath,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                    $successCount++;
                } else {
                    $errors[] = "Gagal memproses {$file->getClientOriginalName()}: " . $response->body();
                }
            } catch (\Exception $e) {
                $errors[] = "Error koneksi pada {$file->getClientOriginalName()}: " . $e->getMessage();
            }
        }

        if ($successCount > 0) {
            $msg = "✅ Berhasil upload & ingest $successCount dokumen.";
            if (count($errors) > 0) {
                $msg .= " Namun ada " . count($errors) . " error.";
                return back()->with('success', $msg)->with('error', implode(' | ', $errors));
            }
            return back()->with('success', $msg);
        }

        return back()->with('error', '❌ Semua upload gagal: ' . implode(' | ', $errors));
    });
});