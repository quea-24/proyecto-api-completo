<?php
// backend/core/Helpers.php
class Helpers {
    
    public static function baseUrl($ruta = '') {
        $protocolo = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $base = dirname($scriptName);
        return $protocolo . $host . $base . '/' . $ruta;
    }
    
    public static function url($ruta = '') {
        return self::baseUrl('') . 'index.php?/' . $ruta;
    }
    
    public static function post($campo, $defecto = '') {
        return $_POST[$campo] ?? $defecto;
    }
    
    public static function get($campo, $defecto = '') {
        return $_GET[$campo] ?? $defecto;
    }
    
    public static function estaAutenticado() {
        return isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true;
    }
    
    public static function redirect($ruta) {
        header('Location: ' . self::url($ruta));
        exit;
    }
    
    public static function sanitizar($dato) {
        return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
    }
}
?>