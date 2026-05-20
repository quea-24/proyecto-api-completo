<?php
require_once 'controllers/ApiController.php';
require_once 'models/Usuario.php'; 

class RegistroController extends ApiController {
    public function store() {
        $input = $this->getInput();

        $usuario = $input['usuario'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        require_once 'functions/validacion.php';
        $errores = [];
        $valUsuario = validarUsuario($usuario);
        if ($valUsuario !== true) $errores[]= $valUsuario;

        $valEmail = validarEmail($email);
        if ($valEmail !== true) $errores[]= $valEmail;

        $valPassword = validarPassword($password);
        if ($valPassword !== true) $errores[]= $valPassword;

        if (!empty($errores)) {
            $this->sendError(implode(', ', $errores), 400);
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->exists($usuario, $email)) {
            $this->sendError('El usuario o email ya existe', 409);
        }

        if ($usuarioModel->create($usuario, $email, $password)) {
            $this->sendSuccess([],'Usuario registrado correctamente', 201);
        } else {
            $this->sendError('Error al registrar usuario', 500);
        }
    }
}
?>