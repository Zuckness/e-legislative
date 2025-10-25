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
        Schema::create('resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('resolution_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('author');
            $table->date('date_filed');
            $table->date('date_approved')->nullable();
            $table->enum('status', ['draft', 'filed', 'approved', 'rejected', 'archived'])->default('draft');
            $table->string('pdf_file_path')->nullable();
            $table->string('pdf_original_name')->nullable();
            $table->integer('pdf_file_size')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('tags')->nullable(); // JSON field for tags
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resolutions');
    }
};
