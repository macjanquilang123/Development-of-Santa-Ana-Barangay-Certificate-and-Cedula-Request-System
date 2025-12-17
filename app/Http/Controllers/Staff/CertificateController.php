<?php

namespace App\Http\Controllers\Staff;

use App\Models\Certificate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    /**
     *  Fetch data for certificates
     */
    public function index()
    {
        $certs = Certificate::paginate(10);
        return view('staff.certificate-request')->with('certs', $certs);
    }
    public function update(Request $request, $id)
    {
        $certificate = Certificate::where('certificate_id', '=', $id)->first();

        if ($request->status == 'Released') {
            $certificate->update([
                'date_released' => now()
            ]);
        } else if (in_array($request->status, ['Rejected', 'On Process', 'Ready to Pickup'])) {
            $certificate->update([
                'date_released' => null
            ]);
        }

        $certificate->update([
            'status' => $request->status,
            'process_by' => $request->user()->name
        ]);

        return back();
    }

    /**
     *  Show specific certificate record
     */
    public function show(Request $request)
    {
        $cert = Certificate::where('certificate_id', '=', $request->certificate)->first();

        return view('staff.show-certificate-details')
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
     *  Download the zone clearance for specific record
     */
    public function download(Request $request, $file)
    {
        return response()->download(public_path('uploads/resident/clearance/' . $file));
    }

    /**
     *  Delete a certificate request
     */
    public function destroy($certificate)
    {
        $certificate = Certificate::where('certificate_id', '=', $certificate)->first();
        $certificate->delete();

        return back();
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

        return view('staff.certificate-request')->with('certs', $certs);
    }

}
