<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Http\Requests\UserRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $users = User::all();
        $setting = Setting::first();

        return view('settings.main', [
            'users' => $users,
            'setting' => $setting
        ]);
    }

    public function deactivation(User $user)
    {
        if ($user['is_active'] == 1) {
            $user->update([
                'is_active' => 0
            ]);
        } else {
            $user->update([
                'is_active' => 1
            ]);
        }

        return redirect()->back();
    }

    public function updateSelections(Setting $setting, SettingsRequest $request)
    {
        if ($request->price) {
            $setting->update([
                'price_tender_selection' => $request->price
            ]);
        }

        if ($request->quantity) {
            $setting->update([
                'quantity_tender_selection' => $request->quantity
            ]);
        }

        return back();
    }

    public function createUser()
    {
        return view('settings.user-create');
    }

    public function storeUser(UserRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => 1,
            'is_admin' => 0
        ]);

        return to_route('settings.main');
    }

    public function editUser(User $user)
    {
        return view('settings.user-edit', [
            'user' => $user
        ]);
    }

    public function updateUser(User $user, UserRequest $request)
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => isset($request->checkbox) ? 1 : 0
        ]);

        return back()->with('status', 'user-updated');
    }

    public function deleteUser(User $user)
    {
        $user->delete();

        return back();
    }
}
