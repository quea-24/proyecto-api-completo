<?php
// backend/controllers/UsuarioController.php
require_once 'controllers/ApiController.php';
require_once 'models/Usuario.php';

class UsuarioController extends ApiController {
    
    public function index() {
        $this->requireAuth();
        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->findAll();

        // Ocultar datos sensibles (Opcion controlador, otra opcion en la consulta)
        foreach ($usuarios as &$usuario) {
            unset($usuario['password_hash']);
        }
        
        $this->sendSuccess($usuarios, 'Usuarios obtenidos correctamente');
    }
    
    public function show($id) {
        $this->requireAuth();
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->findById($id);
        
        if (!$usuario) {
            $this->sendError('Usuario no encontrado', 404);
        }
        
        // Ocultar datos sensibles
        unset($usuario['password_hash']);

        $this->sendSuccess($usuario, 'Usuario obtenido correctamente');
    }
    
    public function store() {
        $this->requireAuth();
        $input = $this->getInput();
        
        $usuario = $input['usuario'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        
        require_once 'functions/validacion.php';
        
        $errores = [];
        $valUsuario = validarUsuario($usuario);
        if ($valUsuario !== true) $errores[] = $valUsuario;
        
        $valEmail = validarEmail($email);
        if ($valEmail !== true) $errores[] = $valEmail;
        
        $valPassword = validarPassword($password);
        if ($valPassword !== true) $errores[] = $valPassword;
        
        if (!empty($errores)) {
            $this->sendError(implode(', ', $errores), 400);
        }
        
        $usuarioModel = new Usuario();
        
        if ($usuarioModel->exists($usuario, $email)) {
            $this->sendError('El usuario o email ya existe', 409);
        }
        
        if ($usuarioModel->create($usuario, $email, $password)) {
            $this->sendSuccess([], 'Usuario creado correctamente', 201);
        } else {
            $this->sendError('Error al crear usuario', 500);
        }
    }
    
    public function update($id) {
        $this->requireAuth();
        $input = $this->getInput();
        
        $usuario = $input['usuario'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        
        require_once 'functions/validacion.php';
        
        $errores = [];
        $valUsuario = validarUsuario($usuario);
        if ($valUsuario !== true) $errores[] = $valUsuario;
        
        $valEmail = validarEmail($email);
        if ($valEmail !== true) $errores[] = $valEmail;
        
        if (!empty($password)) {
            $valPassword = validarPassword($password);
            if ($valPassword !== true) $errores[] = $valPassword;
        }
        
        if (!empty($errores)) {
            $this->sendError(implode(', ', $errores), 400);
        }
        
        $usuarioModel = new Usuario();
        $existing = $usuarioModel->findById($id);
        
        if (!$existing) {
            $this->sendError('Usuario no encontrado', 404);
        }
        
        $usuarioModel->update($id, $usuario, $email);
        
        if (!empty($password)) {
            $usuarioModel->updatePassword($id, $password);
        }
        
        $this->sendSuccess([], 'Usuario actualizado correctamente');
    }
    
    public function delete($id) {
        $this->requireAuth();
        $usuarioModel = new Usuario();
        $existing = $usuarioModel->findById($id);
        
        if (!$existing) {
            $this->sendError('Usuario no encontrado', 404);
        }
        
        if ($usuarioModel->delete($id)) {
            $this->sendSuccess([], 'Usuario eliminado correctamente');
        } else {
            $this->sendError('Error al eliminar usuario', 500);
        }
    }
}
?>