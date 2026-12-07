<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PicController extends Controller
{
    public function index()
    {
        $pics = User::where('role', 'pic')->latest()->get();
        return view('pic.index', compact('pics'));
    }

    public function create()
    {
        return view('pic.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pic',
        ]);

        return redirect()->route('pic.index')->with('success', 'Akun PIC berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pic = User::where('role', 'pic')->findOrFail($id);
        return view('pic.edit', compact('pic'));
    }

    public function update(Request $request, $id)
    {
        $pic = User::where('role', 'pic')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pic->update($data);

        return redirect()->route('pic.index')->with('success', 'Akun PIC berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pic = User::where('role', 'pic')->findOrFail($id);
        $pic->delete();

        return redirect()->route('pic.index')->with('success', 'Akun PIC berhasil dihapus.');
    }
}