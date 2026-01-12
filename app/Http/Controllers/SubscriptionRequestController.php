<?php
namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\UpgradeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionRequestController extends Controller
{
    public function requestUpgrade(Request $request)
    {
        $request->validate([
            'level_id' => 'required|exists:levels,id',
        ]);

        $userId = Auth::id();
        $levelId = $request->input('level_id');

        $existingRequest = UpgradeRequest::where('user_id', $userId)
            ->where('level_id', $levelId)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'Вы уже отправили запрос на этот уровень подписки.');
        }

        UpgradeRequest::create([
            'user_id' => $userId,
            'level_id' => $levelId,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Ваш запрос на повышение подписки отправлен администратору.');
    }

    public function showSubscriptions()
    {
        $user=Auth::user();
        $upgradeHistory = UpgradeRequest::where('user_id', $user->id)->get();
        return view('client.subscribe', compact('user', 'upgradeHistory'));
    }
}