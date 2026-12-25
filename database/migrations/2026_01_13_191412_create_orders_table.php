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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // ვინ შეუკვეთა
        $table->foreignId('restaurant_id')->constrained(); // რომელ რესტორანში
        $table->foreignId('status_id')->constrained(); // რა სტატუსია
        $table->decimal('total_amount', 10, 2);
        $table->string('delivery_report')->nullable(); // აქ შეინახება ატვირთული ფაილის გზა
        $table->softDeletes(); // პუნქტი #9 - Soft Deletes
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
