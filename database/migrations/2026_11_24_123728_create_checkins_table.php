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
        Schema::create('checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organizer_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('checked_in_at')->useCurrent();
            $table->string('method', 20)->default('qr');
            $table->string('result', 20)->default('valid');
            $table->timestamps();

            $table->unique(['ticket_id', 'event_id']);
            $table->index(['event_id', 'checked_in_at']);
            $table->index(['organizer_id', 'checked_in_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkins');
    }
};
