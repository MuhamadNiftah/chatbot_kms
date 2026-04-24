<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('ai_chat')->table('chat_history', function (Blueprint $table) {
            // Tambahkan kolom timestamps jika belum ada
            if (!Schema::connection('ai_chat')->hasColumn('chat_history', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::connection('ai_chat')->table('chat_history', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
