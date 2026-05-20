<?php
// backend/controllers/AuthController.php
require_once 'controllers/ApiController.php';
require_once 'models/Usuario.php';

class AuthController extends ApiController {
    
    public function login() {
        $input = $this->getInput();
        $usuario = $input['usuario'] ?? '';
        $password = $input['password'] ?? '';
        
        if (empty($usuario) || empty($password)) {
            $this->sendError('Usuario y contraseña son requeridos', 400);
        }
        
        $usuarioModel = new Usuario();
        $user = $usuarioModel->authenticate($usuario, $password);
        
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $_SESSION['api_token'] = $token;
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['autenticado'] = true;
            
            $this->sendSuccess([
                'token' => $token,
                'user' => $user
            ], 'Login exitoso');
        } else {
            $this->sendError('Credenciales incorrectas', 401);
        }
    }
    
    public function logout() {
        session_destroy();
        $this->sendSuccess([], 'Logout exitoso');
    }
    
    public function verify() {
        $headers = getallheaders();
        $token = $headers['Authorization'] ?? '';
        $token = str_replace('Bearer ', '', $token);
        
        if ($token === ($_SESSION['api_token'] ?? '')) {
            $this->sendSuccess(['authenticated' => true], 'Token válido');
        } else {
            $this->sendError('Token inválido', 401);
        }
    }
}
?>