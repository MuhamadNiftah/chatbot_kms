<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        $stats = [
            'totalKnowledge' => DB::table('knowledge')->count(),
            'totalDocuments' => DB::table('documents')->count(),
            'systemStatus'   => 'Online',
            'vectorDB'       => 'Connected',
            'accuracy'       => 94,
            // ✅ pakai connection ai_chat
            'totalChats'  => DB::connection('ai_chat')->table('chat_logs')->count(),
            'todayChats'  => DB::connection('ai_chat')->table('chat_logs')
                                ->whereDate('created_at', today())
                                ->count(),
        ];

        $knowledgeByCategory = DB::table('knowledge')
            ->select('kategori', DB::raw('count(*) as count'))
            ->groupBy('kategori')
            ->get();

        // ✅ ambil dari ai_chat.chat_logs
        $recentActivities = DB::connection('ai_chat')
            ->table('chat_logs')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ✅ grafik harian dari ai_chat.chat_logs
        $chartLabels = [];
        $chartData   = [];
        $dailyStats  = [];

        for ($i = 6; $i >= 0; $i--) {
            $date  = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');
            $count = DB::connection('ai_chat')
                        ->table('chat_logs')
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