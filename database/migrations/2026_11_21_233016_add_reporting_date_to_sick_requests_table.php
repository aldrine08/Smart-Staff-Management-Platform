<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sick_requests', function (Blueprint $table) {
            $table->date('reporting_date')
                ->nullable()
                ->after('end_date');
        });
    }

    public function down(): void
    {
        Schema::table('sick_requests', function (Blueprint $table) {
            $table->dropColumn('reporting_date');
        });
    }
};
