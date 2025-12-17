<?php

namespace App\Http\Controllers\Captain;

use App\Models\Certificate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    /**
     *  Fetch data for certificates
     */
    public function index()
    {
        $certs = Certificate::paginate(10);
        return view('captain.certificate-request')->with('certs', $certs);
    }

    /**
     *  Show specific certificate record
     */
    public function show(Request $request)
    {
        $cert = Certificate::where('certificate_id', '=', $request->certificate)->first();

        return view('captain.show-certificate-details')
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
     *  Search for a keyword
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $certs = Certificate::where(function ($query) use ($search) {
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

        return view('captain.certificate-request')->with('certs', $certs);
    }
}
