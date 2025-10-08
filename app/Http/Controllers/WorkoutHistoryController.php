<?php

namespace App\Http\Controllers;

use App\Models\WorkoutHistory;
use Illuminate\Http\Request;

class WorkoutHistoryController extends Controller
{
    public function index($clientId)
    {
        
        $history = WorkoutHistory::where('user_id', $clientId)->get();

        return response()->json($history);
    }
}
