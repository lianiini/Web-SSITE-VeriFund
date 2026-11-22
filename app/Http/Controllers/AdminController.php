<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Show all pending officers
    public function index()
    {
        $user = Auth::user();
        $other = User::where('status','approved')->where('id', '!=', $user->id)->get();
        $pendingOfficers = User::where('role', 'officer')
                            ->where('status', 'pending')
                            ->get();

        return view('admin.pending', compact('pendingOfficers','other'));
    }

    // Approve an officer
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return back()->with('success', 'Officer approved successfully.');
    }

    // Reject an officer
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return back()->with('success', 'Officer request rejected.');
    }

    // update position
    public function updatePosition(Request $request, $id)
    {
        $request->validate([
            'position' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->position = $request->position;
        $user->save();

        return back()->with('success', 'Officer position updated successfully.');
    }
}
