<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Candidate;
use App\Models\Setting;
use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function welcome()
    {
        $candidates = Candidate::orderBy('nomor_urut')->get();
        $totalVoters = Voter::count();
        $votedCount = Voter::where('status_memilih', 1)->count();
        $status = Setting::query()->firstOrCreate([], ['status_pemilihan' => 'ditutup'])->status_pemilihan;

        return view('welcome', compact('candidates', 'totalVoters', 'votedCount', 'status'));
    }

    public function show()
    {
        return view('auth.login', ['defaultMetode' => 'token']);
    }

    public function showAdmin()
    {
        return view('auth.login', ['defaultMetode' => 'admin']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'metode' => 'required|in:admin,token,rfid',
        ]);

        $metode = $request->input('metode');

        if ($metode === 'admin') {
            $data = $request->validate([
                'username' => 'required_without:identifier|nullable|string|max:50',
                'identifier' => 'nullable|string|max:100',
                'password' => 'required|string',
            ], [
                'username.required_without' => 'Username admin wajib diisi.',
                'password.required' => 'Password admin wajib diisi.',
            ]);

            $username = trim((string) ($data['username'] ?? $data['identifier'] ?? ''));
            if ($username === '') {
                return back()
                    ->withErrors(['username' => 'Username admin wajib diisi.'])
                    ->withInput($request->except('password'));
            }

            $admin = Admin::where('username', $username)->first();
            if (!$admin || !Hash::check($data['password'], $admin->password)) {
                return back()
                    ->withErrors(['username' => 'Username atau password admin salah.'])
                    ->withInput($request->except('password'));
            }

            session()->forget('voter_id');
            session(['role' => 'admin', 'admin_id' => $admin->id]);
            session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        $data = $request->validate([
            'identifier' => 'required|string|max:100',
        ], [
            'identifier.required' => $metode === 'token'
                ? 'Token pemilih wajib diisi.'
                : 'UID kartu RFID wajib diisi.',
        ]);

        $field = $metode === 'token' ? 'token' : 'rfid_uid';
        $voter = Voter::where($field, trim($data['identifier']))->first();

        if (!$voter) {
            $message = $metode === 'token'
                ? 'Token pemilih tidak terdaftar.'
                : 'UID kartu RFID tidak terdaftar.';

            return back()
                ->withErrors(['identifier' => $message])
                ->withInput($request->except('password'));
        }

        if ($voter->status_memilih) {
            return back()
                ->withErrors(['identifier' => 'Anda sudah menggunakan hak pilih.'])
                ->withInput($request->except('password'));
        }

        session()->forget('admin_id');
        session(['role' => 'voter', 'voter_id' => $voter->id]);
        session()->regenerate();

        return redirect()->route('voter.ballot');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
