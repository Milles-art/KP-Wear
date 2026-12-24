<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use KpControl\LocalSso\OwnerSession;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAdminWebAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $localSso = app()->isLocal() && config('kp_local_sso.directory');
        if ($localSso) {
            require_once dirname(base_path(), 1).'/KP Control/local-sso/OwnerSession.php';
        }

        $login = fn () => $localSso && $request->isMethod('GET') && ! $request->expectsJson()
            ? OwnerSession::redirectFrom($request, 'kp-wear')
            : redirect()->route('admin.login');

        $user = $request->user();

        if (! $user) {
            return $login();
        }

        abort_unless($user->isActive() && $user->isAdmin(), 403);

        if ($localSso && ! OwnerSession::allows($request, 'kp-wear', (string) $user->getKey())) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $login();
        }

        return $next($request);
    }
}
