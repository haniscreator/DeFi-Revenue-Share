<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dividend_distributions', function (Blueprint $table) {
            $table->id();
            $table->string('tx_hash')->unique();
            $table->decimal('total_eth_amount', 36, 18);
            $table->decimal('eth_price_at_time', 12, 4);
            $table->timestamp('distributed_at');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('claimed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dividend_distributions');
    }
};
?>
