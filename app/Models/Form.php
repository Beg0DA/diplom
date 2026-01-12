<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $table = 'form'; // Specify the table name
    public $timestamps = false;
    protected $fillable = [
        'name',
        'status',
        'question_type',
        'image',
        'open_question_text'
    ];

    public function choices()
    {
        return $this->hasMany(Choice::class, 'id_form');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'id_form');
    }

    public function openQuestion()
    {
        return $this->hasOne(OpenQuestion::class, 'form_id'); // 'form_id' - внешний ключ в open_questions
    }

    // Если Form связана с user (кто создал форму)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
