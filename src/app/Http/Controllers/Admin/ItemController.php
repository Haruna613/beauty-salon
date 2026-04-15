<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ItemRequest;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $itemList = Item::all();

        return view('admin.store.items.item', compact('itemList'));
    }

    public function create()
    {
        return view('admin.store.items.create');
    }

    public function store(ItemRequest $request)
    {
        $item = new Item;

        $item->name = $request->name;
        $item->price = $request->price;
        $item->description = $request->description;

        if($request->hasFile('image'))
        {
            $filename = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/item'), $filename);
            $item->image_path = 'images/item/'.$filename;
        }

        $item->save();

        return redirect()->route('admin.item.index');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('admin.store.items.edit', compact('item'));
    }

    public function update(ItemRequest $request,$id)
    {
        $item = Item::findOrFail($id);

        $item->name = $request->name;
        $item->price = $request->price;
        $item->description = $request->description;

        if($request->hasFile('image'))
        {
            $filename = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/item'), $filename);
            $item->image_path = 'images/item/'.$filename;
        }

        $item->save();

        return redirect()->route('admin.item.index');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return redirect()->route('admin.item.index');
    }
}
