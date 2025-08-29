<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('name');           
            $table->string('platform');       
            $table->string('page_id')->unique(); 
            $table->string('access_token');   
            $table->foreignId('parent_id')->nullable()->constrained('pages')->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pages');
    }
};
