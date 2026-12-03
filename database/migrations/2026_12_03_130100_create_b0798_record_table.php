<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0798_record', function (Blueprint $table) {
            $table->id();
            $table->string('order_no');
            $table->string('account_name');
            $table->string('priority_band');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('source_name');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0798_record');
    }
};
