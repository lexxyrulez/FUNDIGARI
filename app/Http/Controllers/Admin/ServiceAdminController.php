<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\Calendar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.workshop', [
            'services' => Service::orderBy('position')->orderBy('name')->get(),
            'days' => Calendar::openDays(),
            'perTime' => Calendar::perTime(),
            'phone' => Setting::read('phone'),
            'area' => Setting::read('area'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validated($request) + ['position' => (int) Service::max('position') + 1]);

        return back()->with('status', __('Saved.'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return back()->with('status', __('Saved.'));
    }

    public function settings(Request $request): RedirectResponse
    {
        $request->merge(['phone' => $request->filled('phone') ? User::normalisePhone($request->input('phone')) : null]);
        $validated = $request->validate([
            'days' => ['array'],
            'days.*' => ['integer', Rule::in(array_keys(Booking::DAYS))],
            'per_time' => ['required', 'integer', 'between:1,100'],
            'phone' => ['nullable', 'regex:/^0[67]\d{8}$/'],
            'area' => ['nullable', 'string', 'max:300'],
        ]);
        Setting::write('days', implode(',', array_unique(array_map(intval(...), $validated['days'] ?? []))));
        Setting::write('per_time', (string) $validated['per_time']);
        Setting::write('phone', $validated['phone']);
        Setting::write('area', $validated['area'] ?? null);

        return back()->with('status', __('Saved.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'about' => ['nullable', 'string', 'max:200'],
            'price' => ['nullable', 'integer', 'between:0,100000000'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
