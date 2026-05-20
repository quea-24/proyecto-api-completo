<?php
// backend/models/Usuario.php
require_once 'models/Model.php';

class Usuario extends Model {
    protected $table = 'usuarios';
    
    public function create($usuario, $email, $password) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (usuario, email, password_hash) 
             VALUES (:usuario, :email, :password_hash)"
        );
        
        return $stmt->execute([
            'usuario' => $usuario,
            'email' => $email,
            'password_hash' => $password_hash
        ]);
    }
    
    public function update($id, $usuario, $email) {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET usuario = :usuario, email = :email WHERE id = :id"
        );
        
        return $stmt->execute([
            'id' => $id,
            'usuario' => $usuario,
            'email' => $email
        ]);
    }
    
    public function updatePassword($id, $password) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET password_hash = :password_hash WHERE id = :id"
        );
        
        return $stmt->execute([
            'id' => $id,
            'password_hash' => $password_hash
        ]);
    }
    
    public function exists($usuario, $email) {
        $stmt = $this->db->prepare(
            "SELECT id FROM usuarios WHERE usuario = :usuario OR email = :email"
        );
        
        $stmt->execute(['usuario' => $usuario, 'email' => $email]);
        return $stmt->fetch() !== false;
    }
    
    public function authenticate($usuario, $password) {
        $stmt = $this->db->prepare(
            "SELECT id, usuario, email, password_hash FROM usuarios WHERE usuario = :usuario"
        );
        
        $stmt->execute(['usuario' => $usuario]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        }
        
        return false;
    }
}
?>