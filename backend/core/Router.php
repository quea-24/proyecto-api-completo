<?php
class Router {
    public function dispatch() {
        //obtener la ruta usando pathinfo
        $uri = '';
        
        if (isset($_SERVER['PATH_INFO'])) {
            $uri = $_SERVER['PATH_INFO'];
        } else {
            //Usar REQUEST_URI
            $uri = $_SERVER['REQUEST_URI'];
            $uri = strtok($uri, '?');

            $scriptName = $_SERVER['SCRIPT_NAME'];
            $base = dirname($scriptName);

            if (strpos($uri, $base) === 0) {
                $uri = substr($uri, strlen($base));
            }
        }

        $uri = ltrim($uri, '/');

        //Si la URI esta vacia, error
        if (empty($uri)) {
            $this->sendJsonError('Ruta no encontrada', 404);
            return;
        }

        //Separar por /
        $segmentos = explode('/', $uri);

        $recurso = $segmentos[0] ?? '';

        // RUTAS ESPECIALES (endpoints especificos)
        // Ruta para el login   localhost/proyecto_api/auth/login
        if ($recurso == 'auth' && isset($segmentos[1]) && $segmentos[1] === 'login') {
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
            return;
        }

        // Ruta para el logout
        if ($recurso == 'auth' && isset($segmentos[1]) && $segmentos[1] === 'logout') {
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
            return;
        }

        if ($recurso == 'auth' && isset($segmentos[1]) && $segmentos[1] === 'verify') {
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            $controller->verify();
            return;
        }
        
        //Ruta para registro
        if ($recurso === 'registro') {
            require_once 'controllers/RegistroController.php';
            $controller = new RegistroController();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->store();
            } else {
                $this->sendJsonError('Método no permitido', 405);
            }
            return;
        }

        // === RUTAS DE RECURSOS ESTANDAR
        // Mapeo de recursos a los controladores
        $controladores = [
            'usuarios' => 'UsuarioController'
        ];

        if (!isset($controladores[$recurso])) {
            $this->sendJsonError("Recurso '$recurso' no encontrado", 404);
            return;
        }

        $controladorNombre = $controladores[$recurso];
        $archivo = 'controllers/' . $controladorNombre . '.php';

        if (!file_exists($archivo)) {
            $this->sendJsonError("Controlador '$controladorNombre' no encontrado", 500);
            return;
        }

        require_once $archivo;
        $controller = new $controladorNombre();

        $method = $_SERVER['REQUEST_METHOD'];
        // usuarios/45
        $id = isset($segmentos[1]) && is_numeric($segmentos[1]) ? $segmentos[1] : null;

        switch ($method) {
            case 'GET':
                // Si hay id llamar metodo show(), si no index()
                if ($id) {
                    $controller->show($id);
                } else {
                    $controller->index();
                }
                break;
            case 'POST':
                $controller->store();
                break;
            case 'PUT':
                if ($id) {
                    $controller->update($id);
                } else {
                    $this->sendJsonError('ID es requerido para actualizar', 400);
                }
                break;
            case 'DELETE':
                if ($id) {
                    $controller->delete($id);
                } else {
                    $this->sendJsonError('ID es requerido para eliminar', 400);
                }
                break;
            case 'OPTIONS':
                $this->sendOptionsResponse();
                break;
            default:
                $this->sendJsonError('Método no permitido', 405);
                return;    
        }
    }

    private function sendJsonError($message, $code) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode(['error' => $message]);
    }

    private function sendOptionsResponse() {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        http_response_code(200);
        exit;
    }
}    
    
?>