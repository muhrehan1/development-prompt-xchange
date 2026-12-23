<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TicketIntelligenceController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['controller' => 'TicketIntelligenceController']);
    }
}
