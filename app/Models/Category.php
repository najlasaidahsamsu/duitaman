<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'type', 'color', 'tip', 'default_limit', 'is_fixed', 'is_active'];

    protected function casts(): array
    {
        return ['default_limit' => 'integer', 'is_fixed' => 'boolean', 'is_active' => 'boolean'];
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
