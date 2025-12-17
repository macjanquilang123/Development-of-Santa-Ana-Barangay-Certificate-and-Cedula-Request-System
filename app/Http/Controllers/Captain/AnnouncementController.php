<?php

namespace App\Http\Controllers\Captain;

use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AnnouncementController extends Controller
{
    /**
     *  Fetch data for announcement page
     */
    public function index()
    {
        $announcements = Announcement::simplePaginate(1);
        return view('captain.announcement')
            ->withannouncements($announcements);

    }

    /**
     *  Delete an announcement
     */
    public function destroy(Request $request)
    {
        $announcement = Announcement::where('id', '=', $request->announcement)->first();
        $announcement->delete();

        return back();
    }

    /**
     *  Create an announcement
     */
    public function store(Request $request)
    {
        $path = '';
        $fileName = '';
        if ($request->has('image')) {

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $fileName = time() . '.' . $extension;

            $path = 'uploads/announcements/';
            $file->move($path, $fileName);
        }

        Announcement::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
            'image_path' => $path . $fileName

        ]);

        return back();
    }
}
