<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('certificates')) {
            return;
        }

        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained()
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('certificates', 'verification_token')) {
                $table->string('verification_token', 64)
                    ->nullable()
                    ->unique()
                    ->after('certificate_type');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('certificates')) {
            return;
        }

        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'verification_token')) {
                $table->dropColumn('verification_token');
            }

            if (Schema::hasColumn('certificates', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
