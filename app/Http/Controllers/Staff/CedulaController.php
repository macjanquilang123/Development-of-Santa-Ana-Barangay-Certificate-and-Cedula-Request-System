<?php

namespace App\Http\Controllers\Staff;

use App\Models\Cedula;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CedulaController extends Controller
{
    /**
     *  Fetch data for cedula page
     */
    public function index()
    {

        $cedulas = Cedula::paginate(10);

        return view('staff.cedula-request')->with('cedulas', $cedulas);
    }

    /**
     *  Update a specific cedula record's status
     */
    public function update(Request $request, $id)
    {

        $cedula = Cedula::where('cedula_id', '=', $id)->first();

        if ($request->status == 'Released') {
            $cedula->update([
                'date_released' => now()
            ]);
        } else if (in_array($request->status, ['Rejected', 'On Process', 'Ready to Pickup'])) {
            $cedula->update([
                'date_released' => null
            ]);
        }

        $cedula->update([
            'status' => $request->status,
            'process_by' => $request->user()->name
        ]);

        return back();
    }

    /**
     *  Show specific cedula record
     */
    public function show($cedula)
    {
        $cedula = Cedula::where('cedula_id', '=', $cedula)->first();

        return view('staff.show-cedula-details')
            ->withName($cedula->name)
            ->withaddress($cedula->address)
            ->withIcrNumber($cedula->icr_number)
            ->withSex($cedula->sex)
            ->withCivilStatus($cedula->civil_status)
            ->withCitizenship($cedula->citizenship)
            ->withheight($cedula->height)
            ->withweight($cedula->weight)
            ->withprofession($cedula->profession)
            ->withBirthPlace($cedula->birth_place)
            ->withBirthDate($cedula->birth_date);
    }

    /**
     *  Delete a specific cedula record
     */
    public function destroy($cedula)
    {
        $cedula = Cedula::where('cedula_id', '=', $cedula)->first();
        $cedula->delete();

        return back();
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

        return view('staff.cedula-request')->with('cedulas', $cedulas);
    }
}
