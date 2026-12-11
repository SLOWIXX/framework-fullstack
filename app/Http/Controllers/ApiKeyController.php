<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $apiKeys = request()->user()->apiKeys;

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
            'newKey' => session('newKey'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('ApiKeys/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $uuid = 'key-' . Str::uuid();
        $key = Str::random(64);

        ApiKey::create([
            'uuid' => $uuid,
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'key' => hash('sha256', $key),
        ]);

        return redirect()->route('api-keys.index')->with('newKey', ['uuid' => $uuid, 'key' => $key]);
    }

    /**
     * Display the specified resource.
     */
    public function show(ApiKey $apiKey)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== request()->user()->id) {
            abort(403);
        }

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApiKey $apiKey)
    {
        if ($apiKey->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== request()->user()->id) {
            abort(403);
        }

        $apiKey->delete();

        return redirect()->back();
    }
}
