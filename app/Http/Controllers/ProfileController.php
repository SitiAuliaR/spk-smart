<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', [
            'totalUser' => User::count()
        ]);
    }

    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
        ]);

        auth()->user()->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('profile')
            ->with('success', 'Nama berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed',
        ]);

        // ❌ password lama salah
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai'])
                ->withInput();
        }

        // ✅ update password
        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }
}