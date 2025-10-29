<?php

use App\Enums\TransactionStatus;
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
        Schema::create('saving_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saving_wallet_id')->constrained()->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('reference')->nullable();
            $table->double('amount', 20, 4)->default(0);
            $table->double('previous_balance', 20, 4)->default(0);
            $table->double('current_balance', 20, 4)->default(0);
            $table->double('charge', 20, 4)->default(0);
            $table->double('commission', 20, 4)->default(0);
            $table->double('vat', 20, 4)->default(0);
            $table->enum('type', ['debit', 'credit']);
            $table->string('narration')->nullable();
            $table->json('meta')->nullable();
            $table->enum('status', TransactionStatus::values())->nullable();
            $table->string('paymentMethod')->nullable();
            // $table->foreignId('action_by')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_wallet_transactions');
    }
};
