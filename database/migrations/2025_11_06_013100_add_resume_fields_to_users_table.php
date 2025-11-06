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
        Schema::table('users', function (Blueprint $table) {
        // Add all the columns from your old project
        // We use ->nullable() to make them optional
        
        $table->string('title')->nullable();
        $table->text('career_objective')->nullable();
        $table->text('education')->nullable();
        $table->text('internship')->nullable();
        $table->text('skills')->nullable();
        $table->text('references_text')->nullable();
        $table->string('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
