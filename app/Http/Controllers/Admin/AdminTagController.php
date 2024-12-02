<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Tag;
use App\Http\Controllers\Controller;


class AdminTagController extends Controller
{
    public function index()
    {
        $tags = Tag::all(); // Busca todas as tags
        return view('pages.adminTags', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tag,name',
        ]);

        Tag::create(['name' => $request->name]);

        return redirect()->route('admin.tags.index')->with('success', 'Tag created successfully.');
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Tag deleted successfully.');
    }
}
