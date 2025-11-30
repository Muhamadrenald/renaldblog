<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->where('author_id', Auth::user()->id);

        if (request('keyword')) {
            $posts->where('title', 'like', '%' . request('keyword') . '%');
        }

        return view('dashboard.index', ['posts' => $posts->paginate(5)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation
        // $request->validate([
        //     'title' => 'required|unique:posts|min:5|max:255',
        //     'category_id' => 'required',
        //     'body' => 'required',
        // ]);

        Validator::make($request->all(), [
            'title' => 'required|unique:posts|min:5|max:255',
            'category_id' => 'required',
            'body' => 'required|min:10',
        ], [
            'title.required' => 'The title field is required.',
            'category_id.required' => 'Pilih salah satu :attribute.',
            'body.required' => ':attribute harus diisi.',
            'body.min' => ':attribute harus :min karakter atau lebih.',
            // 'required' => 'Field :attribute harus diisi!.',
        ], [
            'title' => 'Judul',
            'category_id' => 'Kategori',
            'body' => 'Tulisan',
        ])->validate();

        Post::create([
            'title' => $request->title,
            'author_id' => Auth::user()->id,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->title),
            'body' => $request->body,
        ]);

        return redirect('/dashboard')->with('success', 'Your post has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validation
        Validator::make($request->all(), [
            'title' => 'required|min:5|max:255|unique:posts,title,' . $post->id,
            'category_id' => 'required',
            'body' => 'required',
        ], [
            'required' => 'Field :attribute harus diisi!.',
        ], [
            'title' => 'Judul',
            'category_id' => 'Kategori',
            'body' => 'Tulisan',
        ])->validate();

        // Update post
        $post->update([
            'title' => $request->title,
            'author_id' => Auth::user()->id,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->title),
            'body' => $request->body,
        ]);

        // Redirect
        return redirect('/dashboard')->with('success', 'Your post has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect('/dashboard')->with('success', 'Your post has been removed!');
    }
}
