<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayPalService
{
    private string $baseUrl;

    public function __construct()
    {
        $mode = config('services.paypal.mode', 'sandbox');
        $this->baseUrl = $mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    private function accessToken(): string
    {
        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.client_secret');

        if (!$clientId || !$secret) {
            throw new RuntimeException('Faltan las credenciales de PayPal en el archivo .env.');
        }

        $response = Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->timeout(30)
            ->post($this->baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (!$response->successful() || !$response->json('access_token')) {
            throw new RuntimeException('PayPal no pudo generar el token de acceso.');
        }

        return $response->json('access_token');
    }

    public function createOrder(float $amountUsd, int $reservationId): array
    {
        $token = $this->accessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(30)
            ->post($this->baseUrl . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'RES-' . $reservationId,
                    'custom_id' => (string) $reservationId,
                    'description' => 'Reservación Mi Marca #' . $reservationId,
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format($amountUsd, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'brand_name' => 'Mi Marca',
                    'landing_page' => 'LOGIN',
                    'user_action' => 'PAY_NOW',
                    'return_url' => route('pagos.paypal.return'),
                    'cancel_url' => route('pagos.paypal.cancel', ['reservacion' => $reservationId]),
                ],
            ]);

        if (!$response->successful() || !$response->json('id')) {
            throw new RuntimeException('No se pudo crear la orden de PayPal.');
        }

        return $response->json();
    }

    public function captureOrder(string $orderId): array
    {
        $token = $this->accessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->withBody('{}', 'application/json')
            ->timeout(30)
            ->post(
                $this->baseUrl . '/v2/checkout/orders/' . urlencode($orderId) . '/capture'
            );

        if (!$response->successful()) {
            $errorData = $response->json();

            \Illuminate\Support\Facades\Log::error('PayPal capture failed', [
                'order_id' => $orderId,
                'http_status' => $response->status(),
                'response' => $errorData,
            ]);

            throw new RuntimeException(
                'PayPal capture failed. HTTP ' . $response->status() .
                    '. Details: ' . json_encode($errorData)
            );
        }

        $data = $response->json();

        \Illuminate\Support\Facades\Log::info('PayPal capture response', [
            'order_id' => $orderId,
            'status' => $data['status'] ?? null,
            'response' => $data,
        ]);

        return $data;
    }
}
