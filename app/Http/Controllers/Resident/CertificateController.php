<?php

namespace App\Http\Controllers\Resident;

use App\Models\User;
use Faker\Provider\sv_SE\Municipality;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CertificateController extends Controller
{
    /**
     *  Fetch data for certificates
     */
    public function index()
    {
        $certs = Certificate::where('user_id', '=', Auth::id())->paginate(10);
        return view('resident.certificate-request')->with('certs', $certs);
    }

    /**
     *  Show specific certificate record
     */
    public function show(Request $request)
    {
        $cert = Certificate::where('certificate_id', '=', $request->certificate)->first();

        return view('resident.show-certificate-details')
            ->withId($request->certificate)
            ->withName($cert->name)
            ->withAge($cert->age)
            ->withCivilStatus($cert->civil_status)
            ->withCitizenship($cert->citizenship)
            ->withZone($cert->zone)
            ->withBarangay($cert->barangay)
            ->withMunicipality($cert->municipality)
            ->withProvince($cert->province)
            ->withSex($cert->sex)
            ->withPurpose($cert->purpose)
            ->withRequestType($cert->request_type)
            ->withZoneClearance($cert->zone_clearance);
    }


    /**
     *  Update a specific certificate record
     */
    public function update(Request $request)
    {
        $certRecord = Certificate::where('certificate_id', '=', $request->certificate)->first();

        $certRecord->update($request->all());

        return back();
    }

    public function create()
    {
        return view('components.certificate-request-form', ['showModal' => true]);
    }

    /**
     *  Create request for certificate
     */
    public function store(Request $request)
    {
        $request->validate([
            'zone_clearance' => 'nullable|mimes:png,jpeg,jpg,pdf,docx'
        ]);

        $currentUser = User::find(Auth::id());

        $file = $request->file('zone_clearance');
        $extension = $file->getClientOriginalExtension();

        $fileName = time() . '.' . $extension;

        $path = 'uploads/resident/clearance/';
        $file->move($path, $fileName);

        $currentUser->certificate()->create([
            'name' => $request['name'],
            'age' => $request['age'],
            'civil_status' => $request->input('civil_status'),
            'citizenship' => $request['citizenship'],
            'zone' => $request->input('zone'),
            'barangay' => $request['barangay'],
            'municipality' => $request['municipality'],
            'province' => $request['province'],
            'sex' => $request->input('sex'),
            'purpose' => $request['purpose'],
            'request_type' => $request->input('certificate_type'),
            'zone_clearance' => $fileName,
        ]);

        return back();
    }


    /**
     *  Search for a keyword
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $cert = Certificate::where('user_id', Auth::id())
            ->where(function ($query) use ($search) {
                $query->where('process_by', 'like', "%$search%")
                    ->orWhere('purpose', 'like', "%$search%")
                    ->orWhere('request_type', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('age', 'like', "%$search%")
                    ->orWhere('civil_status', 'like', "%$search%")
                    ->orWhere('citizenship', 'like', "%$search%")
                    ->orWhere('zone', 'like', "%$search%")
                    ->orWhere('barangay', 'like', "%$search%")
                    ->orWhere('municipality', 'like', "%$search%")
                    ->orWhere('province', 'like', "%$search%")
                    ->orWhere('sex', 'like', "%$search%")
                    ->orWhere('zone_Clearance', 'like', "%$search%")
                    ->orWhere('date_released', 'like', "%$search%")
                    ->orWhere('status', 'like', "%$search%")
                    ->orWhere('created_at', 'like', "%$search%");
            })
            ->paginate(10);

        return view('resident.certificate-request')->with('certs', $cert);
    }
}
