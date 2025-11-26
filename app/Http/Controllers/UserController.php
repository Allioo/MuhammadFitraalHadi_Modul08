<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Handle user deletion (admin-only).
     */
    public function destroy(User $user)
    {
        
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        
        $user->delete();

        return redirect()->route('dashboard')->with('success', 'User ' . $user->name . ' berhasil dihapus.');
    }
}