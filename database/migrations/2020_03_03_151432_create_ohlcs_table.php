<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // "symbol": "EUR/USD",
    // "candle": {
    //    "o": "1.1118", // Open
    //    "h": "1.112", // High
    //    "l": "1.1116", // Low
    //    "c": "1.1117", // Close
    //    "t": 1583244000000, // Time Unix Format (UTC)
    //    "tm": "2020-03-03 14:00:00" // Date Time (UTC)
    // }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ohlcs', function (Blueprint $table) {
            $table->bigIncrements('ohlc_id');
            $table->integer('symbol_id')->unsigned();
            $table->decimal('open', 6, 4);
            $table->decimal('high', 6, 4);
            $table->decimal('low', 6, 4);
            $table->decimal('close', 6, 4);
            $table->bigInteger('uts');
            $table->datetime('utc');
            $table->timestamps();
        });

        Schema::table('ohlcs', function (Blueprint $table) {
            $table->foreign('symbol_id')->references('symbol_id')->on('m_symbols')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ohlcs');
    }
};
