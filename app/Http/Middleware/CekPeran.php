<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peranDiizinkan): Response
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();

        if (! $pengguna || ! $pengguna->isAktif()) {
            return redirect()->route('login');
        }

        if (! in_array($pengguna->peran, $peranDiizinkan, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}