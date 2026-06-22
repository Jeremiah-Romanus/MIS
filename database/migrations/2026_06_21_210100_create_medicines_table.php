<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('category');
            $table->string('dosage_form');
            $table->string('strength')->nullable();
            $table->string('unit')->default('packs');
            $table->string('batch_number')->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(10);
            $table->date('expiry_date')->nullable();
            $table->string('supplier')->nullable();
            $table->string('storage_location')->nullable();
            $table->string('status')->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('category');
            $table->index(['expiry_date', 'quantity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
