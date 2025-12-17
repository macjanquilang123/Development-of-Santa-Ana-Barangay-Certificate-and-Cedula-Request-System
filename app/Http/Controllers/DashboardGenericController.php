<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Models\Announcement;
use App\Models\Cedula;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardGenericController extends Controller
{
    /**
     ** For resident dashboard
     */
    public function resident()
    {
        /**
         * * GET ALL CERTIFICATES & CEDULA DATA
         */
        $obj = new DashboardService();

        $certRows = Certificate::where('user_id', '=', Auth::id())->pluck('status');
        $certData = $obj->countData($certRows);

        $cedRows = Cedula::where('user_id', '=', Auth::id())->pluck('status');
        $cedData = $obj->countData($cedRows);

        $combinedValues = array();
        foreach (array_keys($certData + $cedData) as $key) {
            $combinedValues[$key] = ($certData[$key] + $cedData[$key]);
        }

        /**
         * * GET ALL ANNOUNCEMENTS
         */
        $announcements = Announcement::simplePaginate(1);

        return view('resident.dashboard')
            ->withcombinedValues($combinedValues)
            ->withannouncements($announcements);
    }

    /**
     ** For captain dashboard
     */
    public function captain()
    {
        /**
         * * GET ALL CERTIFICATES & CEDULA DATA
         */
        $obj = new DashboardService();

        $certRows = Certificate::whereIn('status', ['On Process', 'Ready to Pickup'])->pluck('status');
        $certData = $obj->countData($certRows);

        $cedRows = Cedula::whereIn('status', ['On Process', 'Ready to Pickup'])->pluck('status');
        $cedData = $obj->countData($cedRows);

        $combinedValues = $certData[4] + $cedData[4];

        /**
         * * GET ALL NUMBER OF STAFFS & RESIDENTS
         */
        $staffCount = User::where('role', '=', 'Staff')->count();
        $residentCount = User::where('role', '=', 'Resident')->count();

        /**
         * * GET ALL ANNOUNCEMENTS
         */
        $announcements = Announcement::simplePaginate(1);

        return view('captain.dashboard')
            ->withstaffCount($staffCount)
            ->withresidentCount($residentCount)
            ->withcombinedValues($combinedValues)
            ->withannouncements($announcements);
    }

    /**
     ** For staff dashboard
     */
    public function staff()
    {
        /**
         * * GET ALL CERTIFICATES & CEDULA DATA
         */
        $obj = new DashboardService();

        $certRows = Certificate::whereIn('status', ['On Process', 'Ready to Pickup'])->pluck('status');
        $certData = $obj->countData($certRows);

        $cedRows = Cedula::whereIn('status', ['On Process', 'Ready to Pickup'])->pluck('status');
        $cedData = $obj->countData($cedRows);

        $combinedValues = $certData[4] + $cedData[4];


        /**
         * * GET ALL ANNOUNCEMENTS
         */
        $announcements = Announcement::simplePaginate(1);

        return view('staff.dashboard')
            ->withcertReqCount($certData[4])
            ->withcedReqCount($cedData[4])
            ->withcombinedValues($combinedValues)
            ->withannouncements($announcements);
    }
}
