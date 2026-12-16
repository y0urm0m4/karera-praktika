<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'applications'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->softDeletes('deleted_at', 6);
            });
        }
    }

    public function down(): void
    {
        foreach (['users', 'applications'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropSoftDeletes();
            });
        }
    }
};
