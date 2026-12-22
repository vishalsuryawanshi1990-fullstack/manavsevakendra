<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::query()->where('is_admin', true)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Password::min(10)],
        ]);

        $user = new User($data);
        $user->is_admin = true;
        $user->save();

        return back()->with('status', __(':name यांना admin प्रवेश दिला.', ['name' => $user->name]));
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['password' => ['required', Password::min(10)]]);
        $user->forceFill(['password' => $data['password']])->save();

        return back()->with('status', __(':name यांचा पासवर्ड बदलला.', ['name' => $user->name]));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => __('आपण स्वतःचे खाते हटवू शकत नाही.')]);
        }

        $user->forceFill(['is_admin' => false])->save();

        return back()->with('status', __(':name यांचा admin प्रवेश काढला.', ['name' => $user->name]));
    }
}
