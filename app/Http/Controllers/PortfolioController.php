<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the portfolios
     */
    public function index()
    {
        $portfolios = auth()->user()->portfolios()->latest()->get();
        return view('portfolios.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new portfolio
     */
    public function create()
    {
        return view('portfolios.create');
    }

    /**
     * Store a newly created portfolio
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'link' => 'nullable|url|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:5120',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'link' => $validated['link'] ?? null,
        ];

        // Upload attachment if provided
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('portfolios', 'public');
            $data['attachment_path'] = $path;
        }

        Portfolio::create($data);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio item created successfully!');
    }

    /**
     * Show the form for editing the specified portfolio
     */
    public function edit(Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);
        return view('portfolios.edit', compact('portfolio'));
    }

    /**
     * Update the specified portfolio
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'link' => 'nullable|url|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:5120',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'link' => $validated['link'] ?? null,
        ];

        // Upload new attachment if provided
        if ($request->hasFile('attachment')) {
            // Delete old attachment
            if ($portfolio->attachment_path) {
                Storage::disk('public')->delete($portfolio->attachment_path);
            }

            $path = $request->file('attachment')->store('portfolios', 'public');
            $data['attachment_path'] = $path;
        }

        $portfolio->update($data);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio item updated successfully!');
    }

    /**
     * Remove the specified portfolio
     */
    public function destroy(Portfolio $portfolio)
    {
        $this->authorize('delete', $portfolio);

        // Delete attachment if exists
        if ($portfolio->attachment_path) {
            Storage::disk('public')->delete($portfolio->attachment_path);
        }

        $portfolio->delete();

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio item deleted successfully!');
    }
}
