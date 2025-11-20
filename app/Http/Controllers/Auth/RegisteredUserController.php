<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
       $validated = $request->validate([
           'name' => ['required', 'string', 'max:255'],
           'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
           'password' => ['required', 'confirmed', Rules\Password::defaults()],
           'tempat_lahir' => ['nullable', 'string', 'max:100'],
           'tanggal_lahir' => ['nullable', 'date'],
           'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
           'agama' => ['nullable', 'string'],
           'pekerjaan' => ['nullable', 'string'],
           'pekerjaan_lainnya' => ['nullable', 'string', 'max:100'],
           'jabatan' => ['nullable', 'string'],
           'jabatan_lainnya' => ['nullable', 'string', 'max:100'],
       ]);

       // Jika user pilih "Lainnya", ganti nilainya dengan input custom
       if ($validated['pekerjaan'] === 'Lainnya' && !empty($validated['pekerjaan_lainnya'])) {
           $validated['pekerjaan'] = $validated['pekerjaan_lainnya'];
       }
       if ($validated['jabatan'] === 'Lainnya' && !empty($validated['jabatan_lainnya'])) {
           $validated['jabatan'] = $validated['jabatan_lainnya'];
       }
   
       $user = User::create([
           'name' => $validated['name'],
           'email' => $validated['email'],
           'password' => Hash::make($validated['password']),
		   'status' => $request->status ?? 'Tidak Aktif',
           'tempat_lahir' => $validated['tempat_lahir'] ?? null,
           'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
           'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
           'agama' => $validated['agama'] ?? null,
           'pekerjaan' => $validated['pekerjaan'] ?? null,
           'jabatan' => $validated['jabatan'] ?? null,
       ]);

       event(new Registered($user));
       Auth::login($user);

       return redirect(RouteServiceProvider::HOME);
    }

}
