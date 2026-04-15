<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index()
    {
        $blogList = Blog::with('staff', 'category', 'coupon', 'menu')->latest()->paginate(2);

        return view('admin.posts.blogs.blog', compact('blogList'));
    }

    public function create()
    {
        $categories = Category::all();
        $coupons = Coupon::all();
        $menus = Menu::all();

        return view('admin.posts.blogs.create', compact('categories', 'coupons', 'menus'));
    }

    public function store(BlogRequest $request)
    {
        $blog = new Blog();
        $blog->content = $request->content;
        $blog->category_id = $request->category_id;
        $blog->coupon_id = $request->coupon_id;
        $blog->menu_id = $request->menu_id;
        $blog->staff_id = Auth::id();

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/blog'), $filename);
            $blog->image_path = 'images/blog/' . $filename;
        }

        $blog -> save();

        return redirect()->route('admin.blog.index');
    }

    public function show($id)
    {
        $blog = Blog::with('staff')->findOrFail($id);

        return view('admin.posts.blogs.show', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::with('staff')->findOrFail($id);
        $categories = Category::all();
        $coupons = Coupon::all();
        $menus = Menu::all();

        return view('admin.posts.blogs.edit', compact('blog', 'categories', 'coupons', 'menus'));
    }

    public function update(BlogRequest $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $blog->category_id = $request->category_id;
        $blog->content = $request->content;
        $blog->coupon_id = $request->coupon_id;
        $blog->menu_id = $request->menu_id;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/blog'), $filename);
            $blog->image_path = 'images/blog/' . $filename;
        }

        $blog -> save();

        return redirect()->route('admin.blog.index');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image_path && file_exists(public_path($blog->image_path))) {
            unlink(public_path($blog->image_path));
        }

        $blog->delete();

        return redirect()->route('admin.blog.index');
    }
}
