<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = [
        'name',
    ];

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'level_id');
    }
}