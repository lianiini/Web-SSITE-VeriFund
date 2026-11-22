<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function index() {
        $user = Auth::user();
        $other = User::where('status','approved')->where('id', '!=', $user->id)->where('id', '!=', 9)->get();
        return view('profile', compact('user','other'));
    }
}
