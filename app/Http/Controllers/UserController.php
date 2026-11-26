<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // List all registered gym members
    public function viewUserList()
    {
        // Fetch all users who are not administrators, eager loading their bookings
        $users = User::with('bookings')->where('isAdmin', false)->latest()->get();
        return view('pages.admin-panel.users.list', compact('users'));
    }
}
