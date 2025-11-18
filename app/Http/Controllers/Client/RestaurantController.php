<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver; 
use App\Models\Menu;

class RestaurantController extends Controller
{
    public function AllMenu()
    {
        $menu = Menu::latest()->get();
        return view('client.backend.menu.all_menu', compact('menu'));
    }

    // End Method

    public function AddMenu()
    {
        return view('client.backend.menu.add_menu');
    }

    // End Method

    public function StoreMenu(Request $request)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $save_url = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300, 300)->save(public_path('upload/menu/' . $name_gen));
            $save_url = 'upload/menu/' . $name_gen;
        }

        Menu::create([
            'menu_name' => $request->menu_name,
            'image' => $save_url,
        ]);

        $notification = [
            'message' => 'Menu Inserted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.menu')->with($notification);
    }

    // End Method

    public function EditMenu($id)
    {
        $menu = Menu::findOrFail($id);
        return view('client.backend.menu.edit_menu', compact('menu'));
    }

    // End Method

    public function UpdateMenu(Request $request)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $menu_id = $request->id ?? $request->menu_id;
        $menu = Menu::findOrFail($menu_id);

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($menu->image && file_exists(public_path($menu->image))) {
                @unlink(public_path($menu->image));
            }

            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300, 300)->save(public_path('upload/menu/' . $name_gen));
            $save_url = 'upload/menu/' . $name_gen;

            $menu->update([
                'menu_name' => $request->menu_name,
                'image' => $save_url,
            ]);
        } else {
            $menu->update([
                'menu_name' => $request->menu_name,
            ]);
        }

        $notification = [
            'message' => 'Menu Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.menu')->with($notification);
    }

    // End Method

    public function DeleteMenu($id)
    {
        $menu = Menu::findOrFail($id);
        if ($menu->image && file_exists(public_path($menu->image))) {
            @unlink(public_path($menu->image));
        }

        $menu->delete();

        $notification = [
            'message' => 'Menu Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    // End Method

}