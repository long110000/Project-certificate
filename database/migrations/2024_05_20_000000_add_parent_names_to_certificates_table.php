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
        if (! Schema::hasTable('certificates')) {
            return;
        }

        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'father_name')) {
                $table->string('father_name')->nullable()->after('dob');
            }

            if (! Schema::hasColumn('certificates', 'mother_name')) {
                $table->string('mother_name')->nullable()->after('father_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('certificates')) {
            return;
        }

        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'father_name')) {
                $table->dropColumn('father_name');
            }

            if (Schema::hasColumn('certificates', 'mother_name')) {
                $table->dropColumn('mother_name');
            }
        });
    }
};
