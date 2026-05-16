<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\CreatedByTrait;

class Expense extends Model
{
    use CreatedByTrait;

    protected $fillable = [
        'title',
        'date',
        'amount',
        'category',
        'notes',
        'reference_id'
    ];

    protected $dates = ['date'];
}
