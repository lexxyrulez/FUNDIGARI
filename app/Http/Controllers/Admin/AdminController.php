<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Totals;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The super admin sees how many people use the app and helps those who are locked out,
 * but does not see their private records.
 */
class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.index', [
            'search' => $search,
            'totals' => ['People' => User::count()] + Totals::all(),
            'people' => User::query()
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")
                    ->orWhere('organisation', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")))
                ->latest()->paginate(30)->withQueryString(),
        ]);
    }

    public function suspend(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        $user->forceFill(['suspended_at' => $user->suspended_at ? null : now()])->save();

        return back()->with('status', $user->suspended_at ? __('The account is blocked.') : __('The account is open again.'));
    }

    /**
     * People sign in with a phone number, so a forgotten password is fixed by the admin.
     */
    public function password(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        $password = Str::lower(Str::random(8));
        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();

        return back()->with('new_password', ['name' => $user->name, 'phone' => $user->phone, 'password' => $password]);
    }
}
