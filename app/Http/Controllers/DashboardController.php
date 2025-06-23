<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $users = DB::select('select * from users');
        return json_encode([
            'message' => 'Welcome to the Dashboard',
            'users' => $users,
            'status' => 'success'
        ]);
        return json_encode([
            'message' => 'Welcome to the Dashboard',
            'status' => 'success'
        ]);
    }

}
