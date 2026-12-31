<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('students')->insert([
            [
                'studentname' => 'Sophat Samnang',
                'gender' => 'Male',
                'age' => 23,
                'dob' => '2002-11-25',
                'subject' => 'IT Engineering',
                'payment' => 150,
                'phone' => '1234567890',
                'email' => 'sophat.samnang@example.com'
            ],
            [
                'studentname' => 'Tep Piseth',
                'gender' => 'Male',
                'age' => 22,
                'dob' => '2003-11-25',
                'subject' => 'IT AI',
                'payment' => 250,
                'phone' => '1111111111',
                'email' => 'tep.piseth@example.com'
            ],
            [
                'studentname' => 'Jayden Smith',
                'gender' => 'Male',
                'age' => 21,
                'dob' => '2001-11-25',
                'subject' => 'AI IT',
                'payment' => 350,
                'phone' => '2222222222',
                'email' => 'jayden.smith@example.com'
            ]
        ]);
    }
}
