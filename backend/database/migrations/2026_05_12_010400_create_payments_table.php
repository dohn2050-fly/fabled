<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->date('paid_on');
            $table->unsignedBigInteger('amount_cents');
            $table->enum('method', ['ach', 'card', 'wire', 'cash'])->default('ach');
            $table->string('reference')->nullable();
            $table->timestamps();

            $table->index(['paid_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

