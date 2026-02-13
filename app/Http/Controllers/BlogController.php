<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $blogs = Blog::where('user_id', auth()->id())->select(['id', 'text', 'description', 'created_at']);
            return DataTables::of($blogs)
                ->addColumn('action', function ($blog) {
                    return '<a href="' . route('blog.show', $blog) . '" class="px-3 py-1 bg-blue-500 text-white text-xs font-semibold rounded shadow-md hover:bg-blue-600 transition">👁 View</a>
                            <a href="' . route('blog.edit', $blog) . '" class="px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded shadow-md hover:bg-yellow-600 transition">✏️ Edit</a>
                            <form action="' . route('blog.destroy', $blog) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this blog?\')" style="display: inline;">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded shadow-md hover:bg-red-600 transition">🗑 Delete</button>
                            </form>';
                })
                ->editColumn('created_at', function ($blog) {
                    return $blog->created_at->format('d M, Y');
                })
                ->editColumn('description', function ($blog) {
                    return \Illuminate\Support\Str::limit($blog->description, 50);
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view("blog.index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['text', 'description']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('blog.index')->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);
        return view('blog.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);
        return view('blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        $request->validate([
            'text' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['text', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image) {
                \Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        if ($blog->image) {
            \Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully.');
    }
}
