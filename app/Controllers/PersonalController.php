<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class PersonalController extends BaseController
{
    private function autorizado()
    {
        return session()->get('logged_in') === true
            && in_array(session()->get('rol'), ['gerente', 'administrador'], true);
    }

    private function accesoDenegado()
    {
        return redirect()->to(site_url('login'))
            ->with('error', 'No tienes permiso para administrar el personal.');
    }

    public function index()
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        $usuarios = (new UsuarioModel())
            ->select('id_usuario, nombre, email, rol, estado, created_at')
            ->orderBy('id_usuario', 'DESC')
            ->findAll();

        return view('personal/index', [
            'titulo' => 'Gestión de Personal',
            'usuarios' => $usuarios,
        ]);
    }

    public function nuevo()
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        return view('personal/formulario', [
            'titulo' => 'Registrar Personal',
            'usuario' => null,
            'errores' => [],
        ]);
    }

    public function registrar()
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        $datos = $this->validarDatos(null, true);

        if (isset($datos['errores'])) {
            return redirect()->back()->withInput()
                ->with('errores', $datos['errores']);
        }

        $datos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);

        $modelo = new UsuarioModel();
        $modelo->skipValidation(true);

        if (!$modelo->insert($datos)) {
            return redirect()->back()->withInput()
                ->with('errores', $modelo->errors() ?: ['No se pudo registrar al usuario.']);
        }

        return redirect()->to(site_url('personal'))
            ->with('success', 'Personal registrado correctamente.');
    }

    public function editar($id = null)
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        $usuario = (new UsuarioModel())->find((int) $id);

        if (!$usuario) {
            return redirect()->to(site_url('personal'))
                ->with('error', 'El usuario no existe.');
        }

        unset($usuario['password']);

        return view('personal/formulario', [
            'titulo' => 'Editar Personal',
            'usuario' => $usuario,
            'errores' => [],
        ]);
    }

    public function actualizar($id = null)
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        $id = (int) $id;
        $modelo = new UsuarioModel();
        $modelo->skipValidation(true);
        $usuario = $modelo->find($id);

        if (!$usuario) {
            return redirect()->to(site_url('personal'))
                ->with('error', 'El usuario no existe.');
        }

        $datos = $this->validarDatos($id, false);

        if (isset($datos['errores'])) {
            return redirect()->back()->withInput()
                ->with('errores', $datos['errores']);
        }

        if ($datos['password'] === '') {
            unset($datos['password']);
        } else {
            $datos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
        }

        if ($id === (int) session()->get('id_usuario')
            && $datos['estado'] === 'inactivo') {
            return redirect()->back()->withInput()
                ->with('error', 'No puedes desactivar tu propia cuenta mientras estás conectado.');
        }

        if (!$modelo->update($id, $datos)) {
            return redirect()->back()->withInput()
                ->with('errores', $modelo->errors() ?: ['No se pudo actualizar al usuario.']);
        }

        return redirect()->to(site_url('personal'))
            ->with('success', 'Datos del usuario actualizados correctamente.');
    }

    public function cambiarEstado($id = null)
    {
        if (!$this->autorizado()) {
            return $this->accesoDenegado();
        }

        $id = (int) $id;
        $modelo = new UsuarioModel();
        $modelo->skipValidation(true);
        $usuario = $modelo->find($id);

        if (!$usuario) {
            return redirect()->to(site_url('personal'))
                ->with('error', 'El usuario no existe.');
        }

        if ($id === (int) session()->get('id_usuario')) {
            return redirect()->to(site_url('personal'))
                ->with('error', 'No puedes cambiar el estado de tu propia cuenta.');
        }

        $nuevoEstado = $usuario['estado'] === 'activo' ? 'inactivo' : 'activo';

        if (!$modelo->update($id, ['estado' => $nuevoEstado])) {
            return redirect()->to(site_url('personal'))
                ->with('error', 'No se pudo cambiar el estado del usuario.');
        }

        return redirect()->to(site_url('personal'))
            ->with('success', 'Estado cambiado a ' . $nuevoEstado . '.');
    }

    private function validarDatos(?int $id, bool $esNuevo): array
    {
        $nombre = trim((string) $this->request->getPost('nombre'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $rol = (string) $this->request->getPost('rol');
        $estado = (string) ($this->request->getPost('estado') ?? 'activo');

        $errores = [];

        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
            $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errores[] = 'Ingresa un correo electrónico válido.';
        } else {
            $consulta = (new UsuarioModel())->where('email', $email);

            if ($id !== null) {
                $consulta->where('id_usuario !=', $id);
            }

            if ($consulta->first()) {
                $errores[] = 'Ese correo ya está registrado.';
            }
        }

        if ($esNuevo && strlen($password) < 8) {
            $errores[] = 'La contraseña inicial debe tener al menos 8 caracteres.';
        } elseif (!$esNuevo && $password !== '' && strlen($password) < 8) {
            $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
        }

        if (!in_array($rol, ['administrador', 'mozo', 'cocina', 'caja', 'gerente'], true)) {
            $errores[] = 'Selecciona un rol válido.';
        }

        if (!in_array($estado, ['activo', 'inactivo'], true)) {
            $errores[] = 'Selecciona un estado válido.';
        }

        if ($errores) {
            return ['errores' => $errores];
        }

        return [
            'nombre' => $nombre,
            'email' => $email,
            'password' => $password,
            'rol' => $rol,
            'estado' => $estado,
        ];
    }
}
