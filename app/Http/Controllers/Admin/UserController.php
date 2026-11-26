<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends AdminController
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($s = trim((string) $request->input('q', ''))) {
            $query->where(function ($w) use ($s) {
                $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
            });
        }
        if (in_array($request->input('role'), ['admin', 'teacher', 'student'])) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'max:20'],
            'role' => ['required', 'in:admin,teacher,student'],
            'password' => ['required', 'min:6'],
        ], $this->msgs());

        User::create($data);

        return redirect()->route('admin.users.index')->with('ok', __('admin.saved'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'max:20'],
            'role' => ['required', 'in:admin,teacher,student'],
            'password' => ['nullable', 'min:6'],
        ], $this->msgs());

        if (empty($data['password'])) {
            unset($data['password']); // ফাঁকা থাকলে পুরনো পাসওয়ার্ড থাকবে
        }
        if ($user->id === auth()->id()) {
            unset($data['role']); // নিজের রোল বদলানো যাবে না
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('ok', __('admin.saved'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('err', __('admin.cannot_delete_self'));
        }

        $user->delete();

        return back()->with('ok', __('admin.deleted'));
    }
}
