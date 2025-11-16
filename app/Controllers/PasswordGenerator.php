<?php

namespace App\Controllers;

class PasswordGenerator extends BaseController
{
    public function index()
    {
        helper(['form']);

        $input = $this->request->getPost('password');
        $hashed = null;

        if ($input) {
            $hashed = password_hash($input, PASSWORD_DEFAULT);
        }

        return view('dashboard/password_generator', [
            'input' => $input,
            'hashed' => $hashed,
        ]);
    }
}
