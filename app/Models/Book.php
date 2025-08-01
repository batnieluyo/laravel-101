<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'country_id',
        'title',
        'description',
        'yyyy',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'yyyy' => 'integer',
            'published' => 'boolean',
        ];
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
