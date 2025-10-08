<?php

namespace App\Http\Controllers;

use App\Models\FitpanelUser;
use Illuminate\Http\Request;

class FitpanelUserController extends Controller
{
    public function usersByGym($gym_id)
    {
        $users = FitpanelUser::where('gym_id', $gym_id)->get();
        return response()->json($users);
    }
}
