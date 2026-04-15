<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StaffRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\Staff;

class StaffController extends Controller
{
    public function index()
    {
        $staffList = Staff::all();
        return view('admin.store.staffs.staff', compact('staffList'));
    }

    public function create()
    {
        return view('admin.store.staffs.create');
    }

    public function store(StaffRequest $request)
    {
        $staff = new Staff;

        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->password = Hash::make($request->password);
        $staff->role = $request->role;
        $staff->message = $request->message;
        $staff->nomination_fee = $request->nomination_fee;

        if($request->hasFile('image'))
        {
            $filename = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/staff'), $filename);
            $staff->image_path = 'images/staff/'.$filename;
        }

        $staff->save();

        return redirect()->route('admin.staff.index');
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);

        return view('admin.store.staffs.edit', compact('staff'));
    }

    public function update(StaffRequest $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->role = $request->role;
        $staff->message = $request->message;
        $staff->nomination_fee = $request->nomination_fee;

        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        if($request->hasFile('image'))
        {
            $filename = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/staff'), $filename);
            $staff->image_path = 'images/staff/'.$filename;
        }

        $staff->save();

        return redirect()->route('admin.staff.index');
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);

        $staff->delete();

        return redirect()->route('admin.staff.index');
    }
}
