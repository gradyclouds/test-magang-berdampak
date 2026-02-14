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
    Schema::create('courses', function (Blueprint $table) {
        // id (UUID) -> Sesuai permintaan soal
        $table->uuid('id')->primary();
        
        // course_code (String, Unique)
        $table->string('course_code')->unique();
        
        // name (String)
        $table->string('name');
        
        // sks (Integer)
        $table->integer('sks');
        
        // lecturer (String)
        $table->string('lecturer');
        
        // description (Text)
        $table->text('description');
        
        // category (String)
        $table->string('category');
        
        $table->timestamps();
    });
}
};
