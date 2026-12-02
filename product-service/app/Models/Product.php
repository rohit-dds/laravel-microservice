<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'price', 'image','description','manufacturer'])]
class Product extends Model
{
    protected function casts(): array
    {
        return[
            'price'=>'decimal:2'
        ];
    }
}
