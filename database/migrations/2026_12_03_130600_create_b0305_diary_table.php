<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0305_diary', function (Blueprint $table) {
            $table->id();
            $table->string('location_name');
            $table->string('attachment_ref');
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0305_diary');
    }
};
