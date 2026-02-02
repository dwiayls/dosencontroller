<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = [
            [
                'nama' => 'Firmansyah',
                'nip'  => '23492094209222',
            ],
            [
                'nama' => 'Rido Putra',
                'nip'  => '20061003202609',
            ],
            [
                'nama' => 'Dwi Ayu Lestari',
                'nip'  => '20061506202609',
            ],
        ];

        return view('dosen.index', compact('data'));
    }
}
