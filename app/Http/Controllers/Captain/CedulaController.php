<?php

namespace App\Http\Controllers\Captain;

use App\Models\Cedula;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CedulaController extends Controller
{
    /**
     *  Fetch data for cedula page
     */
    public function index()
    {
        $cedulas = Cedula::paginate(10);

        return view('captain.cedula-request')->with('cedulas', $cedulas);
    }

    /**
     *  Show specific cedula record
     */
    public function show(Request $request)
    {
        $cert = Cedula::where('cedula_id', '=', $request->cedula)->first();

        return view('captain.show-cedula-details')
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
     *  Search for a keyword
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $cedulas = Cedula::where(function ($query) use ($search) {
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

        return view('captain.cedula-request')->with('cedulas', $cedulas);
    }
}
