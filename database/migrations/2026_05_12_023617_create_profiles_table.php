<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('title');           // "Full Stack Developer"
        $table->text('bio');
        $table->string('email');
        $table->string('github')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('photo')->nullable();
        $table->string('cv')->nullable();  // archivo PDF del CV
        $table->timestamps();
    });
}
};
