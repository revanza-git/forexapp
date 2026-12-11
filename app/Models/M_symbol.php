<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_symbol extends Model
{
    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'M_symbols_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'symbol_id', 'symbol_name',
    ];
}
