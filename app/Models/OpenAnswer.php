<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpenAnswer extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'quest_id',
        'user_id',
        'answer',
    ];

    /**
     * Get the open question that the answer belongs to.
     */
    public function openQuestion()
    {
        return $this->belongsTo(OpenQuestion::class, 'quest_id');
    }

    /**
     * Get the user who submitted the answer.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}