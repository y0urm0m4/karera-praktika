<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_history', function (Blueprint $table): void {
            $table->increments('id');
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->smallInteger('status_id');
            $table->foreign('status_id')->references('id')->on('application_statuses');
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['application_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_history');
    }
};
