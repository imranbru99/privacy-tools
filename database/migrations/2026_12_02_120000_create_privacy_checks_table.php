<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_checks', function (Blueprint $table) {
            $table->id();
            $table->string('account');
            $table->string('setting');
            $table->date('changed_on')->nullable();
            $table->boolean('tighter')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_checks');
    }
};
