<?php

namespace App\Http\Controllers\Resident;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Cedula;

class CedulaController extends Controller
{
    /**
     *  Fetch data for cedula page
     */
    public function index()
    {
        $cedulas = Cedula::where('user_id', '=', Auth::id())->paginate(10);
        return view('resident.cedula-request')->with('cedulas', $cedulas);
    }

    /**
     *  Show specific cedula record
     */
    public function show(Request $request)
    {
        $cert = Cedula::where('cedula_id', '=', $request->cedula)->first();

        return view('resident.show-cedula-details')
            ->withId($request->cedula)
            ->withName($cert->name)
            ->withAddress($cert->address)
            ->withIcrNumber($cert->icr_number)
            ->withSex($cert->sex)
            ->withCivilStatus($cert->civil_status)
            ->withCitizenship($cert->citizenship)
            ->withWeight($cert->weight)
            ->withHeight($cert->height)
            ->withProfession($cert->profession)
            ->withBirthPlace($cert->birth_place)
            ->withBirthDate($cert->birth_date);
    }

    /**
     *  Update a specific cedula record
     */
    public function update(Request $request)
    {
        $ceduRecord = Cedula::where('cedula_id', '=', $request->cedula)->first();

        $ceduRecord->update($request->all());
        $request->icr_number;
        return back();
    }

    /**
     *  Create a cedula request
     */
    public function store(Request $request)
    {

        $currentUser = User::find(Auth::id());

        $currentUser->cedula()->create([
            'name' => $request['name'],
            'address' => $request['address'],
            'icr_number' => $request['icr-number'],
            'sex' => $request->input('sex'),
            'civil_status' => $request['civil-status'],
            'citizenship' => $request['citizenship'],
            'height' => $request['height'],
            'weight' => $request['weight'],
            'profession' => $request['profession'],
            'birth_place' => $request['birth-place'],
            'birth_date' => $request->input('birth-date')
        ]);
        return back();
    }

    /**
     *  Search for a keyword
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $cedulas = Cedula::where('user_id', Auth::id())
            ->where(function ($query) use ($search) {
                $query->where('process_by', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%")
                    ->orWhere('contact_number', 'like', "%$search%")
                    ->orWhere('icr_number', 'like', "%$search%")
                    ->orWhere('sex', 'like', "%$search%")
                    ->orWhere('citizenship', 'like', "%$search%")
                    ->orWhere('civil_status', 'like', "%$search%")
                    ->orWhere('profession', 'like', "%$search%")
                    ->orWhere('height', 'like', "%$search%")
                    ->orWhere('weight', 'like', "%$search%")
                    ->orWhere('birth_place', 'like', "%$search%")
                    ->orWhere('birth_date', 'like', "%$search%")
                    ->orWhere('date_released', 'like', "%$search%")
                    ->orWhere('status', 'like', "%$search%")
                    ->orWhere('created_at', 'like', "%$search%");
            })
            ->paginate(10);

        return view('resident.cedula-request')->with('cedulas', $cedulas);
    }
}
