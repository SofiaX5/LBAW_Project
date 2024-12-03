<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Tag;
use App\Http\Controllers\Controller;


class AdminTagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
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
        $tag = Tag::find($id);
        if (!$tag) redirect()->route('admin.tags.index')->with('error', 'Tag cannot be found.');
        
        // Delete tag
        try {
            $tag->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.tags.index')
                             ->with('error', 'An error occurred while deleting the tag.');
        }

        return redirect()->route('admin.tags.index')->with('success', 'Tag deleted successfully.');
    }
}
