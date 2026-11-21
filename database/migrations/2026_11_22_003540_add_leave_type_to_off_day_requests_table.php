<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('off_day_requests', function (Blueprint $table) {
            $table->string('leave_type', 50)
                ->default('annual_leave')
                ->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('off_day_requests', function (Blueprint $table) {
            $table->dropColumn('leave_type');
        });
    }
};