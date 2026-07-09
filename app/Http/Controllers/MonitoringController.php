<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        $totalChats = DB::connection('ai_chat')->table('chat_history')->count();
        $missedChats = DB::connection('ai_chat')->table('chat_history')
            ->where('jawaban', 'like', '%Informasi tidak ditemukan%')
            ->count();
            
        $accuracy = $totalChats > 0 
            ? round((($totalChats - $missedChats) / $totalChats) * 100, 1) 
            : 100;

        $stats = [
            'totalKnowledge' => DB::table('knowledge')->count(),
            'totalDocuments' => DB::table('documents')->count(),
            'systemStatus'   => 'Online',
            'vectorDB'       => 'Connected',
            'accuracy'       => $accuracy,
            'totalChats'     => $totalChats,
            'todayChats'     => DB::connection('ai_chat')->table('chat_history')
                            ->whereDate('created_at', today())
                                ->count(),
        ];

        $knowledgeByCategory = DB::table('knowledge')
            ->select('kategori', DB::raw('count(*) as count'))
            ->groupBy('kategori')
            ->get();

        // ✅ ambil dari ai_chat.chat_history
        $recentActivities = DB::connection('ai_chat')
            ->table('chat_history')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ✅ grafik harian dari ai_chat.chat_history
        $chartLabels = [];
        $chartData   = [];
        $dailyStats  = [];

        for ($i = 6; $i >= 0; $i--) {
            $date  = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');
            $count = DB::connection('ai_chat')
                        ->table('chat_history')
                        ->whereDate('created_at', $date)
                        ->count();

            $chartLabels[] = $label;
            $chartData[]   = $count;
            $dailyStats[]  = ['date' => $label, 'count' => $count];
        }

        return view('monitoring', [
            'stats'               => $stats,
            'knowledgeByCategory' => $knowledgeByCategory,
            'recentActivities'    => $recentActivities,
            'dailyStats'          => $dailyStats,
            'chartLabels'         => $chartLabels,
            'chartData'           => $chartData,
        ]);
    }
}