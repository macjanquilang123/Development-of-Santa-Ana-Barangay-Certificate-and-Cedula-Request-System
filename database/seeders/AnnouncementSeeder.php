<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    /**
     *  SEED ANNOUNCEMENT TABLE
     */
    public function run(): void
    {
        /**
         ** NOTE: UNCOMMENT/COMMENT A FACTORY BASE ON REQUIREMENTS.
         * ! ANOTHER: IF USING A RECORD/CREDENTIAL FOR LOGGING IN, MANUALLY CREATE THE ACCOUNT AND MODIFY
         * !          IN DB THE ROLE BASE ON WHAT PURPOSE.
         *
         *  MODIFY THE FOLLOWING BASE ON REQUIREMENTS:
         *  count() - determine how many records will be inserted.
         *  hasAnnouncement() - determine how many records will be inserted that is related to a one user.
         *  forUser() - specify what column in the user table the cedula is related.
         *
         * TO RUN SEEDER:
         *  php artisan db:seeder --class=AnnouncementSeeder
         *
         */

        //? HAS MANY: Populate first the user table and then insert records to announcement table.
        //? Each user record has a role of captain and fields/columns related to captain only
        //! count should not be modified, captain role must only have 1 record in DB
        // User::factory()
        //     ->count(1)
        //     ->captain()
        //     ->hasAnnouncement(3)
        //     ->create();

        //? HAS MANY: Populate first the user table and then insert records to announcement table.
        //? Each user record has a role of staff and fields/columns related to staff only
        // User::factory()
        //     ->count(2)
        //     ->staff()
        //     ->hasAnnouncement(3)
        //     ->create();

        //? BELONGS TO: Populate first the announcement table and then insert a record in the user that is related
        //? to that inserted announcement record
        // Announcement::factory()
        //     ->count(3)
        //     ->forUser([
        //         '<key>' => '<value>',
        //         'role' => '<staff or captain>',
        //     ])
        //     ->create();
    }
}
