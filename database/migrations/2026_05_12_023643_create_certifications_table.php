<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('certifications', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('issuer');              // "Amazon Web Services"
        $table->string('year');
        $table->string('image')->nullable();
        $table->string('verify_url')->nullable();
        $table->integer('order')->default(0);
        $table->timestamps();
    });
}
};
