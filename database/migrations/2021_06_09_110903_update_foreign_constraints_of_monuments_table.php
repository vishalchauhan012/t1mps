<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateForeignConstraintsOfMonumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('monuments', function (Blueprint $table){

            $table->dropForeign(['color_id']);
            $table->dropForeign(['shape_id']);
            $table->dropForeign(['side_id']);
            $table->dropForeign(['type_id']);

            $table->foreign('color_id')->references('id')->on('product_colors')->onDelete('set null');
            $table->foreign('shape_id')->references('id')->on('product_shapes')->onDelete('set null');
            $table->foreign('side_id')->references('id')->on('product_sides')->onDelete('set null');
            $table->foreign('type_id')->references('id')->on('product_types')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
