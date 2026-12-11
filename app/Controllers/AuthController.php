<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole(session()->get('rol'));
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->where('email', $email)
            ->where('estado', 'activo')
            ->first();

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Correo o contraseña incorrectos.');
        }

        $areaSeleccionada = (string) $this->request->getPost('area');
        $areasPermitidas = [
            'mozo' => ['mozo'],
            'cocina' => ['cocina'],
            'caja' => ['caja'],
            'gerencia' => ['gerente', 'administrador'],
        ];

        if (
            !isset($areasPermitidas[$areaSeleccionada])
            || !in_array($usuario['rol'], $areasPermitidas[$areaSeleccionada], true)
        ) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'La cuenta no corresponde al área seleccionada.');
        }

        session()->regenerate();

        session()->set([
            'id_usuario' => (int) $usuario['id_usuario'],
            'nombre'     => $usuario['nombre'],
            'email'      => $usuario['email'],
            'rol'        => $usuario['rol'],
            'logged_in'  => true,
        ]);

        return $this->redirectByRole($usuario['rol']);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Sesión cerrada correctamente.');
    }

    private function redirectByRole(string $rol)
    {
        switch ($rol) {
            case 'mozo':
                return redirect()->to('/mozo');

            case 'cocina':
                return redirect()->to('/cocina');

            case 'administrador':
            case 'gerente':
                return redirect()->to('/admin');

            case 'caja':
                return redirect()->to('/caja');

            default:
                session()->destroy();
                return redirect()->to('/login')
                    ->with('error', 'El rol de esta cuenta no está habilitado.');
        }
    }
}
