<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dateTime('scheduled_at')->nullable()->after('sent_at');
            $table->dateTime('started_at')->nullable()->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn([
                'scheduled_at',
                'started_at',
            ]);
        });
    }
};