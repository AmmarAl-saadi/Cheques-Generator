<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = !$user->is_approved; // Toggle approval status
        $user->save();

        if ($user->is_approved) {
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)
                    ->send(new \App\Mail\AccountActivatedMail($user));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Activation Mail Error: ' . $e->getMessage());
            }
        }

        $statusMessage = $user->is_approved ? 'تم تفعيل الحساب بنجاح.' : 'تم إلغاء تفعيل الحساب.';
        return redirect()->back()->with('success', $statusMessage);
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8',
        ]);

        $user = User::findOrFail($id);
        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', __('Password has been reset successfully.'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', __('You cannot delete your own account.'));
        }
        $user->delete();

        return redirect()->back()->with('success', __('User account deleted successfully.'));
    }
}
