<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourierController extends BaseAdminController
{
    public function index(): View
    {
        $couriers = Courier::query()->withCount('shipments')->orderBy('name')->get();
        return $this->view('couriers.index', compact('couriers'));
    }

    public function create(): View
    {
        return $this->view('couriers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:couriers,code'],
            'tracking_url_template' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'is_active' => ['boolean'],
        ]);
        Courier::create([
            'name' => $request->name,
            'code' => $request->code,
            'tracking_url_template' => $request->tracking_url_template,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.couriers.index')->with('status', 'Courier created.');
    }

    public function edit(Courier $courier): View
    {
        return $this->view('couriers.edit', compact('courier'));
    }

    public function update(Request $request, Courier $courier): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:couriers,code,' . $courier->id],
            'tracking_url_template' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'is_active' => ['boolean'],
        ]);
        $courier->update([
            'name' => $request->name,
            'code' => $request->code,
            'tracking_url_template' => $request->tracking_url_template,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.couriers.index')->with('status', 'Courier updated.');
    }
}
