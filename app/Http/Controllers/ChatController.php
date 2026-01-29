<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AiAgents\EduHelperAgent;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $agent = new EduHelperAgent();

        return response()->json([
            'reply' => $agent->chat($request->message)
        ]);
    }
}
