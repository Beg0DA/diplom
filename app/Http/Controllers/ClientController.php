<?php

namespace App\Http\Controllers;

use App\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $votes = $user->votes()->with('form', 'choice')->get();
        $groupedVotes = $votes->groupBy('id_form'); 

        $openAnswers = $user->openAnswers()->with('openQuestion.form')->get();

        return view('client.index', compact('user', 'groupedVotes', 'openAnswers'));
    }

    public function subscribe()
    {
        $user=User::where('id',Auth::id())->first();
        return view('client.subscribe', compact('user'));
    }

    public function new_form()
    {
        $user=User::where('id',Auth::id())->first();
        return view('client.new_form', compact('user'));
    }

    public function forms(){
        $user=User::where('id',Auth::id())->first();
        return view('client.forms', compact('user'));
    }
}
