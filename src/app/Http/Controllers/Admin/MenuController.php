<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menuList = Menu::all();
        return view('admin.store.menus.menu', compact('menuList'));
    }

    public function create()
    {
        $isSetOptions = [
            0 => '単品',
            1 => 'セット'
        ];
        return view('admin.store.menus.create', compact('isSetOptions'));
    }

    public function store(MenuRequest $request)
    {
        $menu = new Menu;

        $menu->name = $request->name;
        $menu->price = $request->price;
        $menu->duration = $request->duration;
        $menu->description = $request->description;
        $menu->is_set = $request->is_set;

        $menu->save();

        return redirect()->route('admin.menu.index');
    }

    public function edit($id)
    {
        $isSetOptions = [
            0 => '単品',
            1 => 'セット'
        ];
        $menu = Menu::findOrFail($id);

        return view('admin.store.menus.edit', compact('menu', 'isSetOptions'));
    }

    public function update(MenuRequest $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->price = $request->price;
        $menu->duration = $request->duration;
        $menu->description = $request->description;
        $menu->is_set = $request->is_set;

        $menu->save();

        return redirect()->route('admin.menu.index');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $menu ->delete();

        return redirect()->route('admin.menu.index');
    }
}
