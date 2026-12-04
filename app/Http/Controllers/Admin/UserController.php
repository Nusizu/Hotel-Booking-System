<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:tbl_users,email'.($id ? ','.$id : ''),
            'phone' => 'required|max:20',
            'role' => 'required|in:admin,customer',
            'password' => ($id ? 'nullable' : 'required').'|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $users = User::active()->latest('id')->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('image')) {
            $data['img_url'] = upload_image($request->file('image'), 'users');
        }
        unset($data['image']);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort_if($user->archived, 404);
        $bookings = Booking::active()->where('user_id', $user->id)->with(['room.hotel', 'room.roomType', 'payment'])->latest('id')->take(10)->get();

        return view('users.show', ['row' => $user, 'bookings' => $bookings]);
    }

    public function edit(User $user)
    {
        return view('users.edit', ['row' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user->id));
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($request->hasFile('image')) {
            delete_image($user->img_url);
            $data['img_url'] = upload_image($request->file('image'), 'users');
        }
        unset($data['image']);

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa mengarsipkan akun sendiri.');
        }
        $user->archive();

        return back()->with('success', 'Pengguna berhasil diarsipkan.');
    }
}
