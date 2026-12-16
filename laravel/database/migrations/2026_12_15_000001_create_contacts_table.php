<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('fio', 100);
            $table->string('email', 100);
            $table->string('subject', 200)->nullable();
            $table->text('text');
            $table->string('file_path', 1000)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
