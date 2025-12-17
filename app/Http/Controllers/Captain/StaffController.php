<?php

namespace App\Http\Controllers\Captain;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     *  Fetch data for staff page
     */
    public function index()
    {
        $users = User::where('role', '=', 'Staff')->paginate(10);

        return view('captain.staff')->with('users', $users);
    }


    /**
     * Delete the staff's account.
     */
    public function destroy(Request $request)
    {
        $user = User::where('id', '=', $request->staff)->first();
        $user->delete();

        return back();
    }

    /**
     *  Create a staff account
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'contact' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed'],
        ]);

        User::create([
            'role' => 'Staff',
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     *  Search feature
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $users = User::where('role', '=', 'Staff')
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('contact_number', 'like', "%$search%")
                    ->orWhere('created_at', 'like', "%$search%");
            })
            ->paginate(10);

        return view('captain.staff')->with('users', $users);
    }
}
