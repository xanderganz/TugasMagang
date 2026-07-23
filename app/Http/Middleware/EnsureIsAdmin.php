<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $guru = Auth::guard('guru')->user();

        if (! $guru || ! $guru->is_admin) {
            abort(403, 'Hanya superadmin yang boleh akses halaman ini.');
        }

        return $next($request);
    }
}