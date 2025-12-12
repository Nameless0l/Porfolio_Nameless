<?php

namespace App\Http\Controllers;

use App\Models\Award;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AwardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $awards = Award::ordered()->paginate(15);
        return view('admin.awards.index', compact('awards'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nextOrder = Award::max('order') + 1;
        return view('admin.awards.create', compact('nextOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'organization' => 'required|string|max:255',
            'type' => 'required|in:hackathon,competition,certification,prize,other',
            'awarded_at' => 'required|date',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'nullable|url|max:500',
            'order' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
        ]);

        $award = new Award();
        $award->title = $request->title;
        $award->description = $request->description;
        $award->organization = $request->organization;
        $award->type = $request->type;
        $award->awarded_at = $request->awarded_at;
        $award->location = $request->location;
        $award->url = $request->url;
        $award->order = $request->input('order', 0);
        $award->is_featured = $request->has('is_featured') ? (bool)$request->is_featured : false;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('awards', 'public');
            $award->image = $imagePath;
        }

        $award->save();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Distinction ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Award $award)
    {
        return view('admin.awards.show', compact('award'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Award $award)
    {
        return view('admin.awards.edit', compact('award'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Award $award)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'organization' => 'required|string|max:255',
            'type' => 'required|in:hackathon,competition,certification,prize,other',
            'awarded_at' => 'required|date',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'nullable|url|max:500',
            'order' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
        ]);

        $award->title = $request->title;
        $award->description = $request->description;
        $award->organization = $request->organization;
        $award->type = $request->type;
        $award->awarded_at = $request->awarded_at;
        $award->location = $request->location;
        $award->url = $request->url;
        $award->order = $request->input('order', 0);
        $award->is_featured = $request->has('is_featured') ? (bool)$request->is_featured : false;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($award->image) {
                Storage::disk('public')->delete($award->image);
            }

            $imagePath = $request->file('image')->store('awards', 'public');
            $award->image = $imagePath;
        }

        $award->save();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Distinction mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Award $award)
    {
        // Delete image if exists
        if ($award->image) {
            Storage::disk('public')->delete($award->image);
        }

        $award->delete();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Distinction supprimée avec succès.');
    }

    /**
     * Move award up or down in order
     */
    public function move(Award $award, Request $request)
    {
        $direction = $request->input('direction');

        if ($direction === 'up') {
            $award->decrement('order');
        } elseif ($direction === 'down') {
            $award->increment('order');
        }

        return redirect()->route('admin.awards.index')
            ->with('success', 'Ordre modifié avec succès.');
    }
}
