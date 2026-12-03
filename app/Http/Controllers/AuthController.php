<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $v = $request->validate([
            'primer_nombre' => 'required|string|max:100',
            'segundo_nombre' => 'nullable|string|max:100',
            'primer_apellido' => 'required|string|max:100',
            'segundo_apellido' => 'nullable|string|max:100',
            'correo' => 'required|email|max:320|unique:users,email|unique:personas,correo',
            'telefono' => 'nullable|string|max:30',
            'ciudad' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'direccion' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'terminos' => 'accepted'
        ]);

        $user = DB::transaction(function () use ($v) {
            $name = trim(
                ($v['primer_nombre'] ?? '') . ' ' .
                ($v['segundo_nombre'] ?? '') . ' ' .
                ($v['primer_apellido'] ?? '') . ' ' .
                ($v['segundo_apellido'] ?? '')
            );

            $u = User::create([
                'name' => $name,
                'email' => strtolower($v['correo']),
                'password' => Hash::make($v['password'])
            ]);

            Persona::create([
                'user_id' => $u->id,
                'es_cliente' => true,
                'es_empleado' => false,
                'primer_nombre' => $v['primer_nombre'],
                'segundo_nombre' => $v['segundo_nombre'] ?? null,
                'primer_apellido' => $v['primer_apellido'],
                'segundo_apellido' => $v['segundo_apellido'] ?? null,
                'correo' => strtolower($v['correo']),
                'telefono' => $v['telefono'] ?? null,
                'ciudad' => $v['ciudad'] ?? null,
                'departamento' => $v['departamento'] ?? null,
                'direccion' => $v['direccion'] ?? null,
                'activo' => true
            ]);

            $u->assignRole('cliente');

            return $u;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', '¡Tu cuenta se creó correctamente! Ya puedes solicitar reservaciones.');
    }

    public function login(Request $request)
    {
        $v = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $v['email'] = strtolower($v['email']);

        if (!Auth::attempt($v, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales ingresadas no son correctas.'
            ]);
        }

        $user = Auth::user();

        if ($user->persona && !$user->persona->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Tu cuenta está desactivada. Contacta con Mi Marca.'
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', '¡Bienvenido/a!');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $persona = $user->persona;

        return view('account.profile', compact('user', 'persona'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $persona = $user->persona;

        abort_unless($persona, 404);

        $data = $request->validate([
            'primer_nombre' => 'required|string|max:100',
            'segundo_nombre' => 'nullable|string|max:100',
            'primer_apellido' => 'required|string|max:100',
            'segundo_apellido' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:30',
            'ciudad' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'direccion' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
        ]);

        if ($request->hasFile('foto')) {
            $oldFoto = $persona->foto;

            $newFoto = $request->file('foto')->store('personas', 's3');

            if (!$newFoto) {
                return back()->with('error', 'No se pudo guardar la fotografía. Inténtalo nuevamente.');
            }

            $data['foto'] = $newFoto;
        }

        $persona->update($data);

        if (isset($newFoto) && $oldFoto) {
            Storage::disk('s3')->delete($oldFoto);
        }

        $user->update([
            'name' => trim(
                ($data['primer_nombre'] ?? '') . ' ' .
                ($data['segundo_nombre'] ?? '') . ' ' .
                ($data['primer_apellido'] ?? '') . ' ' .
                ($data['segundo_apellido'] ?? '')
            )
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Tu información se actualizó correctamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
