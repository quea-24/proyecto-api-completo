<?php 
class ApiController {
    protected function sendResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        echo json_encode($data);
        exit;
    }

    protected function sendError($message, $statusCode = 400) {
        $this->sendResponse(['error'=>$message], $statusCode);
    }

    protected function sendSuccess($data = [], $message = 'Success', $statusCode = 200) {
        $this->sendResponse([
            'success'=> true,
            'message'=> $message,
            'data'=> $data
        ], $statusCode);
    }

    protected function getInput() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $_POST;
        }
        return $input;
    }

    protected function requireAuth() {
        $headers = getallheaders();
        $token = $headers['Authorization'] ?? '';
        $token = str_replace('Bearer ', '', $token);

        if ($token !== ($_SESSION['api_token'] ?? '')) {
            $this->sendError('No autorizado', 401);
        }
    }
}
?>