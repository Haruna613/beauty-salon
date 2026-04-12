<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    public function index()
    {
        // スタッフ情報を紐付けて、作成日の新しい順に取得
        $newsList = News::with('staff')->latest()->paginate(2);
        return view('admin.posts.news.news', compact('newsList'));
    }

    // 新規作成画面（後ほど作成）
    public function create()
    {
        return view('admin.posts.news.create');
    }

    public function store(Request $request)
    {
        // バリデーション
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $news = new News();
        $news->title = $request->title;
        $news->subtitle = $request->subtitle;
        $news->description = $request->description;
        $news->content = $request->content;
        $news->staff_id = Auth::id(); // ログイン中のスタッフID

        // 画像の保存処理
        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/news'), $filename);
            $news->image_path = 'images/news/' . $filename;
        }

        $news->save();

        return redirect()->route('admin.news.index')->with('success', 'ニュースを投稿しました');
    }

    // 詳細画面（後ほど作成）
    public function show($id)
    {
        $news = News::with('staff')->findOrFail($id);
        return view('admin.posts.news.show', compact('news'));
    }

    public function edit($id)
    {
        $news = News::with('staff')->findOrFail($id);
        return view('admin.posts.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $news->title = $request->title;
        $news->subtitle = $request->subtitle;
        $news->content = $request->content;
        $news->description = $request->description;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/news'), $filename);
            $news->image_path = 'images/news/' . $filename;
        }

        $news->save();

        return redirect()->route('admin.news.index');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        if ($news->image_path && file_exists(public_path($news->image_path))) {
            unlink(public_path($news->image_path));
        }

        $news->delete();

        return redirect()->route('admin.news.index');
    }
}
