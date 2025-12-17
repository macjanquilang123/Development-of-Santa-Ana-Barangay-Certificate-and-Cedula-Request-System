<?php

namespace App\Services;

class DashboardService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function countData($rows){
        $onProcessCount = 0;
        $readyToPickupCount = 0;
        $rejectedCount = 0;
        $released = 0;
        $total = $rows->count();

        foreach ($rows as $row) {
            switch ($row) {
                case 'On Process':
                    $onProcessCount++;
                    break;
                case 'Ready to Pickup':
                    $readyToPickupCount++;
                    break;
                case 'Rejected':
                    $rejectedCount++;
                    break;
                case 'Released':
                    $released++;
                    break;
            }
        }
        return [ $onProcessCount, $readyToPickupCount, $rejectedCount, $released, $total];
    }
}
