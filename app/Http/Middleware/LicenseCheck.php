<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LicenseCheck
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $domain = $request->getHost();
        $licenseKey = config('app.license_key');
        $salt = config('app.license_salt');

        // Menggunakan Bcrypt untuk keamanan lebih tinggi (Hash Check)
        // Jika key diawali dengan $2y$ (Bcrypt), gunakan Hash::check
        if (str_starts_with($licenseKey, '$2y$')) {
            if (!\Illuminate\Support\Facades\Hash::check($domain . $salt, $licenseKey)) {
                return response()->view('errors.license', [], 403);
            }
        } 
        // Fallback ke MD5 untuk kompatibilitas lama (atau jika belum di-hash)
        else {
            $expectedKey = md5($domain . $salt);
            if ($licenseKey !== $expectedKey) {
                return response()->view('errors.license', [], 403);
            }
        }

        return $next($request);
    }

}
