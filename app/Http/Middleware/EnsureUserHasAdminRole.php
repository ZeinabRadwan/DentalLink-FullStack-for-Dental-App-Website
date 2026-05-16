<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasAdminRole
{
    /**
     * Roles allowed to access the admin dashboard.
     */
    protected array $adminRoles = [
        'super_admin',
        'sales_manager',
        'warehouse',
        'finance',
        'support',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->hasAnyRole($this->adminRoles)) {
            abort(403, 'You do not have access to the admin dashboard.');
        }

        return $next($request);
    }
}
