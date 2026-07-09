<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total dokumen
        $totalDocuments = DB::table('documents')->count();
        
        // Hitung total knowledge
        $totalKnowledge = DB::table('knowledge')->count();
        
        // Hitung chat hari ini
        $chatToday = DB::connection('ai_chat')->table('chat_history')
            ->whereDate('created_at', today())
            ->count();
        
        // Hitung total semua chat untuk hitung akurasi
        $allChatsCount = DB::connection('ai_chat')->table('chat_history')->count();
        $missedChats = DB::connection('ai_chat')->table('chat_history')
            ->where('jawaban', 'like', '%Informasi tidak ditemukan%')
            ->count();
            
        $botAccuracy = $allChatsCount > 0 
            ? round((($allChatsCount - $missedChats) / $allChatsCount) * 100, 1) 
            : 100;
        
        // Get recent documents
        $recentDocuments = DB::table('documents')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get recent knowledge
        $recentKnowledge = DB::table('knowledge')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', [
            'totalDocuments' => $totalDocuments,
            'totalKnowledge' => $totalKnowledge,
            'chatToday' => $chatToday,
            'botAccuracy' => $botAccuracy,
            'recentDocuments' => $recentDocuments,
            'recentKnowledge' => $recentKnowledge,
        ]);
    }
}
