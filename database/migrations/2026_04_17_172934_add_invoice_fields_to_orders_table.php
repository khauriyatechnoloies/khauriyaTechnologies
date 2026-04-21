<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('invoice_number')->nullable()->unique();
            $table->string('invoice_pdf')->nullable();

            // GST support
            $table->decimal('tax_amount', 10, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_number',
                'invoice_pdf',
                'tax_amount'
            ]);
        });
    }
};
