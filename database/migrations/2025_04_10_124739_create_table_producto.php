<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_productos', function (Blueprint $table) {
            $table->id();
            $table->string('seller_sku')->nullable();
            $table->string('name')->nullable();
            $table->string('category')->nullable();
            $table->string('categories')->nullable();
            $table->text('description')->nullable();
            $table->string('brand')->nullable();
            $table->string('shipment_type')->nullable();
            $table->string('product_id')->nullable();
            $table->string('condition')->nullable();
            $table->string('megapixels')->nullable();
            $table->string('optical_zoom')->nullable();
            $table->string('system_memory')->nullable();
            $table->string('number_cpus')->nullable();
            $table->string('network')->nullable();
            $table->string('operator_code')->nullable();
            $table->string('price')->nullable();
            $table->string('stock')->nullable();
            $table->string('codigo_barras')->nullable();
            $table->string('statusF')->nullable();
            $table->string('statusE')->nullable();
            $table->text('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_productos');
    }
};
