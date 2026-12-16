<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'custom_name',
        'limit_amount',
    ];

    protected function casts(): array
    {
        return [
            'limit_amount' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

}
