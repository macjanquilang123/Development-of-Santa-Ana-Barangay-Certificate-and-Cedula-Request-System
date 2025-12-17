<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class ImageController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'image' => 'nullable|mimes:png,jpeg,jpg'
        ]);

        $user = User::findOrFail(Auth::id());

        if($request->has('image')){

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $fileName = time() . '.' . $extension;

            $path = 'uploads/resident/profile/';
            $file->move($path, $fileName);

            if(File::exists($user->image_path)){
                File::delete($user->image_path);
            }
        }

        $user->update([
            'image_path' => $path.$fileName
        ]);

        return back();
    }
}
