<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ohlc extends Model
{
    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'ohlc_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'symbol_id', 'open', 'high', 'low', 'close', 'uts', 'utc',
    ];
}
