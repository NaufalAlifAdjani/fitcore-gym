<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('check_ins', function (Blueprint $table): void {
            $table->foreignId('membership_id')->nullable()->change();

            if (! Schema::hasColumn('check_ins', 'visitor_type')) {
                $table->string('visitor_type', 20)->default('member')->after('membership_id')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table): void {
            if (Schema::hasColumn('check_ins', 'visitor_type')) {
                $table->dropIndex(['visitor_type']);
                $table->dropColumn('visitor_type');
            }

            $table->foreignId('membership_id')->nullable(false)->change();
        });
    }
};
