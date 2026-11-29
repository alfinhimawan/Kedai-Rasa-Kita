<?php

namespace App\Http\Middleware;

use App\Enums\Peran;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    // AB-25: Pemeriksaan peran pengguna pada rute
    public function handle(Request $request, Closure $next, string ...$peranDiizinkan): Response
    {
        $pengguna = $request->user();

        if (! $pengguna) {
            return redirect()->route('login');
        }

        $peranPengguna = $pengguna->peran instanceof Peran
            ? $pengguna->peran->value
            : (string) $pengguna->peran;

        if (! in_array($peranPengguna, $peranDiizinkan, true)) {
            abort(403);
        }

        return $next($request);
    }
}
