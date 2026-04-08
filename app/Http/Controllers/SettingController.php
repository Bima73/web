<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'QuickPOS'),
            'store_address' => Setting::get('store_address', ''),
            'store_phone' => Setting::get('store_phone', ''),
            'payment_qris' => Setting::get('payment_qris', '1'),
            'payment_tunai' => Setting::get('payment_tunai', '1'),
            'payment_transfer' => Setting::get('payment_transfer', '1'),
            'payment_split' => Setting::get('payment_split', '1'),
            'pin_lock' => Setting::get('pin_lock', '0'),
            'face_unlock' => Setting::get('face_unlock', '0'),
        ];

        $employees = User::where('role', '!=', 'owner')->get();

        return view('settings.index', compact('settings', 'employees'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'nullable|string',
            'store_phone' => 'nullable|string|max:20',
            'payment_qris' => 'nullable',
            'payment_tunai' => 'nullable',
            'payment_transfer' => 'nullable',
            'payment_split' => 'nullable',
            'pin_lock' => 'nullable',
            'face_unlock' => 'nullable',
        ]);

        Setting::set('store_name', $data['store_name']);
        Setting::set('store_address', $data['store_address'] ?? '');
        Setting::set('store_phone', $data['store_phone'] ?? '');
        Setting::set('payment_qris', isset($data['payment_qris']) ? '1' : '0');
        Setting::set('payment_tunai', isset($data['payment_tunai']) ? '1' : '0');
        Setting::set('payment_transfer', isset($data['payment_transfer']) ? '1' : '0');
        Setting::set('payment_split', isset($data['payment_split']) ? '1' : '0');
        Setting::set('pin_lock', isset($data['pin_lock']) ? '1' : '0');
        Setting::set('face_unlock', isset($data['face_unlock']) ? '1' : '0');

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function addEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:cashier,admin',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'message' => 'Karyawan berhasil ditambahkan!']);
    }

    public function deleteEmployee(User $user)
    {
        $user->update(['is_active' => false]);
        return response()->json(['success' => true]);
    }
}
