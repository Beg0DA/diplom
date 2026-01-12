<?php

namespace App\Http\Controllers;

use App\Application;
use App\Models\UpgradeRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Form;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function aindex()
    {
        $user = User::where('id', Auth::id())->first();
        $requests = UpgradeRequest::where('status', 'pending')->with('user', 'level')->get();
        return view('admin.aindex', compact('user','requests'));
    }

    public function new_form()
    {
        $user = User::where('id', Auth::id())->first();

        return view('admin.new_form', compact('user'));
    }

    public function forms()
    {
        $user = User::where('id', Auth::id())->first();

        return view('admin.forms', compact('user'));
    }

    public function form_create()
    {
        $user = User::where('id', Auth::id())->first();
        
        return redirect()->route('admin.aindex');
    }

    public function form_finish(Form $form)
    {
        $form->status = 'finished';
        $form->save();

        return redirect()->back()->with('success', 'Голосование завершено!');
    }

    public function approveRequest(UpgradeRequest $request)
    {
        $request->update(['status' => 'approved']);
        $request->user()->update(['level' => $request->level_id]);

        return redirect()->back()->with('success', 'Запрос одобрен.');
    }

    public function rejectRequest(Request $request, UpgradeRequest $upgradeRequest)
    {
        $request->validate(['why_no' => 'required|string|max:255']);
        $upgradeRequest->update(['status' => 'rejected', 'why_no' => $request->input('why_no')]);

        return redirect()->back()->with('success', 'Запрос отклонен.');
    }
}
