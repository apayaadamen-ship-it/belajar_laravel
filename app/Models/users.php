<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    public function transactions()
    {
        return $this->hasMany(Transactions::class);
    }
}
