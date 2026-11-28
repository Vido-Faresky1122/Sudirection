<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index($id)
    {
        $users = User::all();
        $user = User::get()->where('id', $id)->first();
        $title = 'Admin Dashboard - Sudirection';

        return view('profile.admin.index', [
            'title' => $title,
            'user' => $user,
            'users' => $users,
        ]);
    }
}
