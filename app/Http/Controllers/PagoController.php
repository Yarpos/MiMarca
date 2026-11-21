<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reservacion;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PagoController extends Controller
{
    private function validarPropietario(Reservacion $reservacion): void
    {
        $persona = auth()->user()->persona;

        abort_unless(
            $persona && (int) $reservacion->persona_id === (int) $persona->id,
            403,
            'Esta reservación no pertenece a tu cuenta.'
        );
    }

    public function checkout(Reservacion $reservacion)
    {
        $this->validarPropietario($reservacion);

        abort_unless(
            $reservacion->estado === Reservacion::ESTADO_APROBADA,
            403,
            'Solo puedes pagar una reservación aprobada.'
        );

        if ($reservacion->pagoCompletado()->exists()) {
            return redirect()->route('reservaciones.show', $reservacion)
                ->with('success', 'Esta reservación ya tiene un pago completado.');
        }

        $rate = (float) config('services.paypal.hnl_per_usd', 26.00);
        abort_if($rate <= 0, 500, 'La tasa de cambio de PayPal no está configurada correctamente.');

        $totalHnl = (float) $reservacion->precio_servicio;
        $totalUsd = round($totalHnl / $rate, 2);

        return view('reservaciones.pagar', compact('reservacion', 'totalHnl', 'totalUsd', 'rate'));
    }

    public function iniciar(Request $request, Reservacion $reservacion, PayPalService $paypal)
    {
        $this->validarPropietario($reservacion);

        abort_unless($reservacion->estado === Reservacion::ESTADO_APROBADA, 403);
        abort_if($reservacion->pagoCompletado()->exists(), 409, 'La reservación ya está pagada.');

        $rate = (float) config('services.paypal.hnl_per_usd', 26.00);
        $totalHnl = (float) $reservacion->precio_servicio;
        $totalUsd = round($totalHnl / $rate, 2);

        try {
            $order = $paypal->createOrder($totalUsd, $reservacion->id);

            $approvalUrl = collect($order['links'] ?? [])
                ->firstWhere('rel', 'approve')['href'] ?? null;

            if (!$approvalUrl) {
                throw new RuntimeException('PayPal no devolvió el enlace de aprobación.');
            }

            Pago::create([
                'reservacion_id' => $reservacion->id,
                'forma_pago' => 'PayPal',
                'paypal_order_id' => $order['id'],
                'moneda' => 'USD',
                'tipo_cambio' => $rate,
                'subtotal' => $totalUsd,
                'impuesto' => 0,
                'total' => $totalUsd,
                'resumen' => 'Reservación #' . $reservacion->id . ' - L. ' . number_format($totalHnl, 2),
                'estado' => Pago::ESTADO_PENDIENTE,
            ]);

            return redirect()->away($approvalUrl);
        } catch (\Throwable $e) {
            Log::error('PayPal create order error', ['message' => $e->getMessage()]);
            return redirect()->route('reservaciones.show', $reservacion)
                ->with('error', 'No fue posible iniciar el pago con PayPal. Intenta nuevamente.');
        }
    }

    public function retorno(Request $request, PayPalService $paypal)
    {
        $orderId = $request->query('token');

        if (!$orderId) {
            return redirect()->route('reservaciones.index')
                ->with('error', 'PayPal no devolvió un identificador de pago.');
        }

        $pago = Pago::where('paypal_order_id', $orderId)->first();

        if (!$pago) {
            return redirect()->route('reservaciones.index')
                ->with('error', 'No encontramos la orden de pago asociada.');
        }

        $reservacion = $pago->reservacion;
        $this->validarPropietario($reservacion);

        if ($pago->estado === Pago::ESTADO_COMPLETADO) {
            return redirect()->route('reservaciones.show', $reservacion)
                ->with('success', 'El pago ya había sido confirmado.');
        }

        try {
            $capture = $paypal->captureOrder($orderId);

            if (($capture['status'] ?? '') !== 'COMPLETED') {
                $pago->update(['estado' => Pago::ESTADO_FALLIDO]);
                return redirect()->route('reservaciones.show', $reservacion)
                    ->with('error', 'PayPal no confirmó el pago. No se registró como completado.');
            }

            $captureData = $capture['purchase_units'][0]['payments']['captures'][0] ?? [];
            $captureId = $captureData['id'] ?? null;
            $captureAmount = (float) ($captureData['amount']['value'] ?? 0);
            $expectedAmount = (float) $pago->total;

            if (!$captureId || abs($captureAmount - $expectedAmount) > 0.01) {
                $pago->update(['estado' => Pago::ESTADO_FALLIDO]);
                Log::warning('PayPal capture amount mismatch', [
                    'order' => $orderId,
                    'expected' => $expectedAmount,
                    'received' => $captureAmount,
                ]);

                return redirect()->route('reservaciones.show', $reservacion)
                    ->with('error', 'No se pudo validar el importe recibido por PayPal.');
            }

            DB::transaction(function () use ($pago, $captureId) {
                $pago->update([
                    'paypal_capture_id' => $captureId,
                    'estado' => Pago::ESTADO_COMPLETADO,
                    'fecha_pago' => now(),
                ]);
            });

            return redirect()->route('reservaciones.show', $reservacion)
                ->with('success', '¡Pago realizado y confirmado correctamente por PayPal!');
        } catch (\Throwable $e) {
            Log::error('PayPal capture error', ['order' => $orderId, 'message' => $e->getMessage()]);
            return redirect()->route('reservaciones.show', $reservacion)
                ->with('error', 'PayPal no pudo confirmar el pago. Si realizaste el cobro, contacta a Mi Marca antes de intentarlo nuevamente.');
        }
    }

    public function cancelar(Reservacion $reservacion)
    {
        $this->validarPropietario($reservacion);

        return redirect()->route('reservaciones.show', $reservacion)
            ->with('info', 'Cancelaste el proceso de pago. Tu reservación continúa aprobada y puedes intentarlo nuevamente.');
    }
}
