<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:tbl_users,email,'.$user->id,
            'phone' => 'required|max:20',
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($request->hasFile('image')) {
            delete_image($user->img_url);
            $data['img_url'] = upload_image($request->file('image'), 'users');
        }
        unset($data['image']);

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
