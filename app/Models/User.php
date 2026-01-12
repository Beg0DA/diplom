<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    public $timestamps = false;

    protected $fillable = [
        'name',
        'login',
        'email',
        'password',
        'avatar'
    ];

    public function isAdmin()
    {
        if ($this->level == 10) return true;
    }
    public function hasVoted(Form $form)
    {
        return $this->votes()->where('id_form', $form->id)->exists();
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'id_user');
    }
    public function currentLevel()
    {
        return $this->belongsTo(Level::class, 'level', 'id');
    }
    public function level()
    {
        return $this->belongsTo(Level::class, 'level');
    }
    public function hasAnsweredOpenQuestion(Form $form)
    {
        if (!$form->openQuestion) {
            return false;
        }
        return $form->openQuestion->answers()->where('user_id', $this->id)->exists();
    }

    public function openAnswers()
    {
        return $this->hasMany(OpenAnswer::class, 'user_id');
    }
}
