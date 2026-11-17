<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Models\Carrier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(): View
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->paginate(15);
        return view('carriers.index', compact('carriers'));
    }

    public function store(StoreCarrierRequest $request): RedirectResponse
    {
        $carrier = Carrier::create($request->validated());

        return redirect()->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} ({$carrier->code}) added.");
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        $carrier = Carrier::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:191'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $carrier->update($validated);

        return redirect()->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} updated.");
    }
}
