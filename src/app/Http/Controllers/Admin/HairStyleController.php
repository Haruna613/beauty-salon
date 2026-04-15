<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\HairStyleRequest;
use App\Models\HairStyle;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;

class HairStyleController extends Controller
{
    public function index()
    {
        $hairStyleList = HairStyle::with('staff')->latest()->paginate(2);

        return view('admin.posts.hair-styles.hair-style', compact('hairStyleList'));
    }

    public function create()
    {
        $tags = \App\Models\Tag::all();
        return view('admin.posts.hair-styles.create', compact('tags'));
    }

    public function store(HairStyleRequest $request)
    {
        $request->validate([
            'description' => 'required',
            'image' => 'required|image',
            'tags' => 'array', // タグが複数選択されるため配列
        ]);

        $hairStyle = new HairStyle;
        $hairStyle->description = $request->description;
        $hairStyle->staff_id = Auth::id();

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/hair-style'), $filename);
            $hairStyle->image_path = 'images/hair-style/' . $filename;
        }

        if ($request->filled('tags')) {
            // sync() を使うと、選択されたタグのIDを中間テーブルに一括登録してくれます
            $hairStyle->tags()->sync($request->tags);
        }

        $hairStyle -> save();

        return redirect()->route('admin.hair-style.index');
    }

    public function show($id)
    {
        $hairStyle = HairStyle::with('staff')->findOrFail($id);

        return view('admin.posts.hair-styles.show', compact('hairStyle'));
    }

    public function edit($id)
    {
        $hairStyle = HairStyle::with('staff')->findOrFail($id);
        $tags = Tag::all();

        return view('admin.posts.hair-styles.edit', compact('hairStyle', 'tags'));
    }

    public function update(HairStyleRequest $request, $id)
    {
        $hairStyle = HairStyle::findOrFail($id);
        $hairStyle->description = $request->description;
        $hairStyle->staff_id = Auth::id();

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/hair-style'), $filename);
            $hairStyle->image_path = 'images/hair-style/' . $filename;
        }

        if ($request->filled('tags')) {
            $hairStyle->tags()->sync($request->tags);
        }

        $hairStyle->save();

        return redirect()->route('admin.hair-style.index');
    }

    public function destroy($id)
    {
        $hairStyle = HairStyle::findOrFail($id);

        if ($hairStyle->image_path && file_exists(public_path($hairStyle->image_path))) {
            unlink(public_path($hairStyle->image_path));
        }

        $hairStyle->delete();

        return redirect()->route('admin.hair-style.index');
    }
}
