<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'username' => ['nullable','string','max:50','unique:users,username'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8'],
            'is_admin' => ['sometimes','boolean'],
            'verified' => ['sometimes','boolean'],
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->username = $data['username'] ?? null;
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->is_admin = $request->boolean('is_admin');
        if ($request->boolean('verified')) {
            $user->email_verified_at = now();
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Gebruiker aangemaakt');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'username' => ['nullable','string','max:50', Rule::unique('users','username')->ignore($user->id)],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'password' => ['nullable','string','min:8'],
            'is_admin' => ['sometimes','boolean'],
            'verified' => ['sometimes','boolean'],
        ]);

        $user->name = $data['name'];
        $user->username = $data['username'] ?? null;
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->is_admin = $request->boolean('is_admin');
        $user->email_verified_at = $request->boolean('verified') ? ($user->email_verified_at ?? now()) : null;

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Gebruiker bijgewerkt');
    }

    public function toggleAdmin(User $user)
    {
        // Prevent yourself from demoting the last admin (optioneel safety):
        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->with('status', 'Kan laatste admin niet demoten.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return back()->with('status', $user->is_admin ? 'Gebruiker gepromoveerd tot admin' : 'Adminrechten verwijderd');
    }
}
