<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetAuditUserContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'pgsql') {
            return $next($request);
        }

        $userId = Auth::id();
        $connection->select(
            "SELECT set_config('app.mi_marca_user_id', ?, false)",
            [$userId === null ? '' : (string) $userId]
        );

        try {
            return $next($request);
        } finally {
            // Evita que el ID de un usuario permanezca en una conexión reutilizada.
            $connection->select("SELECT set_config('app.mi_marca_user_id', '', false)");
        }
    }
}
