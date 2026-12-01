<?php

namespace App\Http\Controllers;

use App\Models\PasswordRecoveryCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class PasswordRecoveryController extends Controller
{
    public function requestForm()
    {
        return view('auth.password.request');
    }

    public function sendCode(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:320']]);
        $email = strtolower(trim($data['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        // Respuesta genérica para no revelar si una dirección está registrada.
        if (!$user) {
            return back()->with('status', 'Si el correo está registrado, recibirás un código de verificación.');
        }

        $code = (string) random_int(100000, 999999);
        PasswordRecoveryCode::where('user_id', $user->id)->delete();

        $recovery = PasswordRecoveryCode::create([
            'user_id' => $user->id,
            'email' => $email,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
        ]);

        try {
            Mail::html($this->emailHtml($code), function ($message) use ($email) {
                $message->to($email)
                    ->subject('Código de recuperación de contraseña | Mi Marca');
            });
        } catch (\Throwable $exception) {
            $recovery->delete();
            report($exception);
            return back()->withErrors(['email' => 'No pudimos enviar el correo de recuperación. Verifica la configuración de correo e intenta nuevamente.'])->withInput();
        }

        Session::put('password_recovery_user_id', $user->id);
        Session::put('password_recovery_email', $email);
        Session::forget('password_recovery_verified');

        return redirect()->route('password.recovery.verify')
            ->with('status', 'Enviamos un código de verificación a tu correo registrado. El código vence en 5 minutos.');
    }

    public function verifyForm()
    {
        abort_unless(Session::has('password_recovery_user_id'), 403);
        return view('auth.password.verify');
    }

    public function verifyCode(Request $request)
    {
        abort_unless(Session::has('password_recovery_user_id'), 403);
        $data = $request->validate(['code' => ['required', 'digits:6']]);

        $recovery = PasswordRecoveryCode::where('user_id', Session::get('password_recovery_user_id'))
            ->latest('id')->first();

        if (!$recovery || $recovery->expires_at->isPast() || $recovery->attempts >= 5) {
            PasswordRecoveryCode::where('user_id', Session::get('password_recovery_user_id'))->delete();
            Session::forget(['password_recovery_user_id', 'password_recovery_email', 'password_recovery_verified']);
            throw ValidationException::withMessages(['code' => 'El código expiró o superó el número de intentos. Solicita uno nuevo.']);
        }

        if (!Hash::check($data['code'], $recovery->code_hash)) {
            $recovery->increment('attempts');
            throw ValidationException::withMessages(['code' => 'El código ingresado no es correcto.']);
        }

        $recovery->update(['verified_at' => now()]);
        Session::put('password_recovery_verified', true);

        return redirect()->route('password.recovery.reset');
    }

    public function resetForm()
    {
        abort_unless(Session::get('password_recovery_verified') === true, 403);
        return view('auth.password.reset');
    }

    public function resetPassword(Request $request)
    {
        abort_unless(Session::get('password_recovery_verified') === true, 403);
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $userId = Session::get('password_recovery_user_id');
        DB::transaction(function () use ($userId, $data) {
            $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
            $user->update(['password' => Hash::make($data['password'])]);
            PasswordRecoveryCode::where('user_id', $userId)->delete();
        });

        Session::forget(['password_recovery_user_id', 'password_recovery_email', 'password_recovery_verified']);

        return redirect()->route('login')->with('success', 'Tu contraseña se actualizó correctamente. Ya puedes iniciar sesión.');
    }

    private function emailHtml(string $code): string
    {
        return '<div style="font-family:Arial,sans-serif;background:#f7f4ef;padding:32px;color:#17212b">'
            . '<div style="max-width:560px;margin:auto;background:white;border-radius:16px;padding:36px">'
            . '<h1 style="color:#df7957;margin-top:0">Mi Marca</h1>'
            . '<h2>Recuperación de contraseña</h2>'
            . '<p>Recibimos una solicitud para cambiar la contraseña de tu cuenta.</p>'
            . '<p>Tu código de verificación es:</p>'
            . '<div style="font-size:32px;letter-spacing:8px;font-weight:bold;text-align:center;padding:20px;background:#f7f4ef;border-radius:12px">' . e($code) . '</div>'
            . '<p><strong>Este código vence en 5 minutos.</strong></p>'
            . '<p>Si no solicitaste este cambio, puedes ignorar este correo. Tu contraseña no será modificada.</p>'
            . '<hr><small>Mi Marca · Este correo fue enviado automáticamente.</small></div></div>';
    }
}
