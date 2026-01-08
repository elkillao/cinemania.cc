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
        Schema::create('auto_add_logs', function (Blueprint $table) {
            $table->id();
            $table->string('content_type')->nullable(); // movie or tv_show
            $table->string('content_title')->nullable();
            $table->string('tmdb_id')->nullable();
            $table->string('status')->default('success'); // success or failed
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auto_add_logs');
    }
};
