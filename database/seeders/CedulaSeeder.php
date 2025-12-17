<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cedula;

class CedulaSeeder extends Seeder
{
    /**
     * SEED CEDULA TABLE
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
         *  hasCedula() - determine how many records will be inserted that is related to a one user.
         *  forUser() - specify what column in the user table the cedula is related.
         *
         * TO RUN SEEDER:
         *  php artisan db:seeder --class=CedulaSeeder
         *
         */

        //? HAS MANY: Populate first the user table and then insert records to cedula table.
        //? Each record in cedula table is related to a user
        // User::factory()
        //     ->count(2)
        //     ->hasCedula(3)
        //     ->create();

        //? BELONGS TO: Populate first the cedula table and then insert a record in the user that is related
        //? to that inserted cedula record
        // Cedula::factory()
        //     ->count(3)
        //     ->forUser([
        //         '<key>' => '<value>'
        //     ])
        //     ->create();
    }
}
