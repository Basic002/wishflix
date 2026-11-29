<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlatformRequest;
use App\Http\Requests\UpdatePlatformRequest;
use App\Models\Platform;
use Illuminate\Contracts\View\View;

class PlatformController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('platforms.index', [
            'platforms' => Platform::withCount('games')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('platforms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlatformRequest $request)
    {
        Platform::create($request->validated());

        return redirect()->route('platforms.index')->with('success', 'Plateforme créée !');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Platform $platform): View
    {
        return view('platforms.edit', [
            'platform' => $platform,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlatformRequest $request, Platform $platform)
    {
        $platform->update($request->validated());

        return redirect()->route('platforms.index')->with('success', 'Plateforme mise à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platform $platform)
    {
        $platform->games()->detach();
        $platform->delete();

        return redirect()->route('platforms.index')->with('success', 'Plateforme supprimée !');
    }
}
