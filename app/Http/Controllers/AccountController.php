<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('account.edit', ['user' => $this->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['phone' => User::normalisePhone($request->input('phone'))]);

        $this->user()->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'organisation' => [config('site.organisation') ? 'required' : 'nullable', 'string', 'max:150'],
            'phone' => ['required', 'regex:/^0[67]\d{8}$/', Rule::unique('users', 'phone')->ignore($this->user()->id)],
        ], $this->phoneMessages()));

        return back()->with('status', __('Saved.'));
    }

    public function password(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $this->user()->update(['password' => $validated['password']]);

        return back()->with('status', __('Your password is changed.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['delete_password' => ['required', 'current_password']]);

        $user = $this->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __('Your account and all its records have been deleted.'));
    }
}
