<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        Schema::create('articles', function (Blueprint $table) {
        $table->id();     // PRIMARY KEY UNSIGNED BIGINT AUTOINCREMENT
        $table->string('title')->unique(); // VARCHAR
        $table->text('body')->nullable(); // TEXT
        $table->date('date');          // DATE
        $table->unsignedBigInteger('user_id');     // UNSIGNED BIGINT AUTOINCREMENT
        
        // La siguiente línea crea campos created_at y updated_at
        $table->timestamps();  
        });
    }

    public function down() {
        Schema::drop('articles');
    }
};
