<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Base controller for all Admin (Blade) dashboard controllers.
 * Admin uses session-based auth and Blade views.
 */
abstract class BaseAdminController extends Controller
{
    /**
     * Default guard for admin authentication.
     */
    protected string $guard = 'web';

    /**
     * View namespace for admin Blade views.
     */
    protected string $viewNamespace = 'admin';

    /**
     * Return a view with the admin layout.
     */
    protected function view(string $view, array $data = []): View
    {
        return view("{$this->viewNamespace}.{$view}", $data);
    }

    /**
     * Redirect to admin dashboard.
     */
    protected function redirectToDashboard(): RedirectResponse
    {
        return redirect()->route('admin.dashboard');
    }
}
