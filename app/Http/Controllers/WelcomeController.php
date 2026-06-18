<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class WelcomeController extends Controller
{

    // METODOS: PUBLIC, PROTECTED, PRIVATE
    public function inicio() {
        //pueder ser accedidos desde las rutas
        $nombre = $this->getNombre();
        return view('welcome', [
            'nombre' => $nombre
        ]);
    }

    // SOLAMENTE SE PUEDEN LLAMAR DENTRO DEL CONTROLADOR,
    // NO PUEDEN SER LLAMADO DESDE LAS RUTAS
    // User::all()->toArray();
    /*
    $usuario = new User();

        // 2. Asignamos los valores a cada columna
        $usuario->name = 'Juan Pérez';
        $usuario->email = 'juan@example.com';
        // IMPORTANTE: En Laravel las contraseñas siempre se encriptan con Hash::make
        $usuario->password = Hash::make('mi_contrasenia_segura');

        // 3. Guardamos en la base de datos (Laravel hace el INSERT por detrás)
        $usuario->save();
    */

    private function getNombre() {
        return "Julián";
    }

    // ES EL CUAL PUEDE HEREDAR LOS METODOS A SUS HIJOS Y QUE ELLOS
    // PUEDAN USARLOS

    protected function herencia() {
        return "Hola, soy el padre";
    }

}
