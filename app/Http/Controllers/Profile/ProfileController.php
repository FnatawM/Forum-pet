<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        // создаём профиль, если нет
        $profile = $user->profile ?? $user->profile()->create([
            'full_name' => $user->name,
            'description' => '',
        ]);

        return view('profile.index', compact('profile'));
    }



}
