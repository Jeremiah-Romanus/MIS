<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('distributed_by')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('recipient_unit');
            $table->date('distributed_on');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['distributed_on', 'recipient_unit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
