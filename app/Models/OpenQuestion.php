<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpenQuestion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'question',
        'user_id',
        'form_id',
    ];

    /**
     * Get the form that owns the open question.
     */
    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class, 'form_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(OpenAnswer::class, 'quest_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}