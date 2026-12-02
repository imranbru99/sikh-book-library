<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurbani_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->string('language_name');
            $table->date('borrowed_on')->nullable();
            $table->string('borrower');
            $table->boolean('returned')->default(false);
            $table->string('shelf_code');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurbani_books');
    }
};
