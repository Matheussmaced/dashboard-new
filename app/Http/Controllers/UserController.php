<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {   // regras de negocio
        // variaveis e conteúdos -> view
        // uso o . para acessar a pasta views e o arquivo index.blade.php

        $users = User::all();

        return view('users.index', [
            'greeting' => 'Hello world!',
            'users' => $users
        ]);
        // return User::all();
    }

    public function show(User $user)
    {
        return view('users.show', [
            'user' => $user
        ]);
    }
}
