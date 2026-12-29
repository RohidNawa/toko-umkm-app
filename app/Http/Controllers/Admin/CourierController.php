<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourierRequest;
use App\Http\Requests\Admin\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourierController extends Controller
{
    /**
     * Display a listing of master shipping couriers.
     */
    public function index(): View
    {
        $couriers = Courier::orderBy('name')->paginate(15);

        return view('admin.couriers.index', compact('couriers'));
    }

    /**
     * Show the form for creating a new courier.
     */
    public function create(): View
    {
        return view('admin.couriers.create');
    }

    /**
     * Store a newly created courier in storage.
     */
    public function store(StoreCourierRequest $request): RedirectResponse
    {
        Courier::create($request->validated());

        return redirect()->route('admin.couriers.index')->with('success', 'Kurir berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified courier.
     */
    public function edit(Courier $courier): View
    {
        return view('admin.couriers.edit', compact('courier'));
    }

    /**
     * Update the specified courier in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): RedirectResponse
    {
        $courier->update($request->validated());

        return redirect()->route('admin.couriers.index')->with('success', 'Kurir berhasil diperbarui.');
    }

    /**
     * Remove the specified courier from storage.
     */
    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return redirect()->route('admin.couriers.index')->with('success', 'Kurir berhasil dihapus.');
    }
}
