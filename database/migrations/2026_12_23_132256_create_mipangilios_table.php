<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mipangilios')) {
            Schema::create('mipangilios', function (Blueprint $table) {
                $table->id();
                $table->string('whatsapp_number')->nullable();
                $table->string('fungu_la_wiki')->nullable();
                $table->text('maelezo_fungu')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mipangilios');
    }
};
