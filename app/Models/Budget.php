<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Budget extends Model
{
    protected $fillable = ['month', 'amount'];

    protected function casts(): array
    {
        return [
            'month' => 'immutable_date:Y-m-d',
            'amount' => 'integer',
        ];
    }
}
