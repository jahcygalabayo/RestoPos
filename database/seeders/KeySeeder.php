<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
use Hash;
use Laravel\Passport\ClientRepository;
class KeySeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $client = new ClientRepository();

        $client->createPersonalAccessClient(null, 'Default personal access client', 'http://your.redirect.path');



    }
}
