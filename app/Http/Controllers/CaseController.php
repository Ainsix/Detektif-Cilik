<?php

namespace App\Http\Controllers;

class CaseController extends Controller
{
    public function index()
    {
        $cases = collect([
            (object) [
                'id' => 1,
                'number' => 1,
                'level' => 'mudah',
                'is_solved' => false,
                'title' => 'Misteri sperma luber',
                'description' => 'ketahuan di lab 25 ada sperma luber di lantai, punya siapakah itu',
            ],
            (object) [
                'id' => 2,
                'number' => 2,
                'level' => 'sedang',
                'is_solved' => false,
                'title' => 'celana awi ketinggalan di lab TA',
                'description' => 'Ini deskripsi dummy kasus kedua, awi lupa celananya di lab TA dan sekarang malah ilang',
            ],
            (object) [
                'id' => 3,
                'number' => 3,
                'level' => 'sulit',
                'is_solved' => true,
                'title' => 'spion kiri zikri ilang',
                'description' => 'Ini deskripsi dummy kasus ketiga, spion zikri ilang dan ada tisu sperma di dashboard nya',
            ],
        ]);

        return view('cases.index', compact('cases'));
    }

    public function show($id)
    {
        return 'Halaman detail kasus #' . $id;
    }
}