<?php

namespace App\Http\Controllers;


class ProfileController extends Controller
{
    public function index()
    {

        $data = [
            'name' => '田中太郎',
            'age' => 25,
            'hobbies' => ['プログラミング', '読書', '旅行'],
        ];

        return view('profile', $data);
    }
}
