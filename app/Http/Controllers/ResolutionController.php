<?php

namespace App\Http\Controllers;

use App\Models\Resolution;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ResolutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Resolution::with('category');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        
        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('resolution_number', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }
        
        $resolutions = $query->latest()->paginate(10);
        $categories = Category::where('is_active', true)->get();
        
        return view('resolutions.index', compact('resolutions', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('resolutions.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'resolution_number' => 'required|unique:resolutions,resolution_number',
            'title' => 'required|max:255',
            'description' => 'nullable',
            'author' => 'required|max:255',
            'date_filed' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'tags' => 'nullable|string',
            'notes' => 'nullable'
        ]);
        
        // Handle PDF upload
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $path = $file->store('resolutions', 'public');
            
            $validated['pdf_file_path'] = $path;
            $validated['pdf_original_name'] = $file->getClientOriginalName();
            $validated['pdf_file_size'] = $file->getSize();
        }
        
        // Process tags
        if ($validated['tags']) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }
        
        Resolution::create($validated);
        
        return redirect()->route('resolutions.index')
            ->with('success', 'Resolution created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Resolution $resolution)
    {
        return view('resolutions.show', compact('resolution'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resolution $resolution)
    {
        $categories = Category::where('is_active', true)->get();
        return view('resolutions.edit', compact('resolution', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resolution $resolution)
    {
        $validated = $request->validate([
            'resolution_number' => ['required', Rule::unique('resolutions')->ignore($resolution->id)],
            'title' => 'required|max:255',
            'description' => 'nullable',
            'author' => 'required|max:255',
            'date_filed' => 'required|date',
            'date_approved' => 'nullable|date',
            'status' => 'required|in:draft,filed,approved,rejected,archived',
            'category_id' => 'required|exists:categories,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'tags' => 'nullable|string',
            'notes' => 'nullable'
        ]);
        
        // Handle PDF upload
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($resolution->pdf_file_path) {
                Storage::disk('public')->delete($resolution->pdf_file_path);
            }
            
            $file = $request->file('pdf_file');
            $path = $file->store('resolutions', 'public');
            
            $validated['pdf_file_path'] = $path;
            $validated['pdf_original_name'] = $file->getClientOriginalName();
            $validated['pdf_file_size'] = $file->getSize();
        }
        
        // Process tags
        if ($validated['tags']) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }
        
        $resolution->update($validated);
        
        return redirect()->route('resolutions.show', $resolution)
            ->with('success', 'Resolution updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resolution $resolution)
    {
        // Delete PDF file if exists
        if ($resolution->pdf_file_path) {
            Storage::disk('public')->delete($resolution->pdf_file_path);
        }
        
        $resolution->delete();
        
        return redirect()->route('resolutions.index')
            ->with('success', 'Resolution deleted successfully!');
    }
}
