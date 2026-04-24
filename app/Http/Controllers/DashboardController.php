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
        
        // Hitung chat hari ini (jika ada table chats)
        $chatToday = 0;
        if (DB::getSchemaBuilder()->hasTable('chats')) {
            $chatToday = DB::table('chats')
                ->whereDate('created_at', today())
                ->count();
        }
        
        // Akurasi bot (default 94%, bisa di-update jika ada table)
        $botAccuracy = 94;
        if (DB::getSchemaBuilder()->hasTable('bot_stats')) {
            $botAccuracy = DB::table('bot_stats')
                ->latest('created_at')
                ->value('accuracy') ?? 94;
        }
        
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
