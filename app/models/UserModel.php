<?php
require_once __DIR__ . '/Database.php';

class UserModel
{
    protected $db;
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create($name, $email, $passwordHash)
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password) VALUES (:name,:email,:password)');
        $ok = $stmt->execute([':name'=>$name,':email'=>$email,':password'=>$passwordHash]);
        if ($ok) return (int)$this->db->lastInsertId();
        return false;
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email'=>$email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function linkEmpleadoRecord($userId, $name, $email)
    {
        try {
            $stmt = $this->db->prepare('INSERT INTO empleado (nombre, email, user_id) VALUES (:nombre, :email, :user_id)');
            return $stmt->execute([':nombre'=>$name, ':email'=>$email, ':user_id'=>$userId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function isEmpleado($userId)
    {
        $stmt = $this->db->prepare('SELECT id_empleado FROM empleado WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn() ?: false;
    }

    public function isLider($userId)
    {
        $stmt = $this->db->prepare('SELECT id_lider FROM lider WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn() ?: false;
    }

    public function getEmpleadoIdByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT id_empleado FROM empleado WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchColumn();
    }

    public function getLiderIdByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT id_lider FROM lider WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchColumn();
    }

    // Leader request methods
    public function hasLeaderRequest($userId)
    {
        try {
            $stmt = $this->db->prepare('SELECT 1 FROM leader_requests WHERE user_id = :uid AND status = "pending" LIMIT 1');
            $stmt->execute([':uid' => $userId]);
            return (bool)$stmt->fetchColumn();
        } catch (PDOException $e) {
            // Si la tabla leader_requests no existe aún, no hacemos que la app falle.
            return false;
        }
    }

    public function createLeaderRequest($userId, $name, $email)
    {
        try {
            $stmt = $this->db->prepare('INSERT INTO leader_requests (user_id, name, email, status) VALUES (:uid, :name, :email, "pending")');
            return $stmt->execute([':uid'=>$userId, ':name'=>$name, ':email'=>$email]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function listLeaderRequests()
    {
        $stmt = $this->db->query('SELECT * FROM leader_requests WHERE status = "pending" ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function setLeaderRequestStatus($requestId, $status)
    {
        $stmt = $this->db->prepare('UPDATE leader_requests SET status = :status WHERE id = :id');
        return $stmt->execute([':status'=>$status, ':id'=>$requestId]);
    }

    public function getLeaderRequestById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM leader_requests WHERE id = :id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function createLiderForUser($userId, $name)
    {
        try {
            $stmt = $this->db->prepare('INSERT INTO lider (nombre, user_id) VALUES (:nombre, :user_id)');
            return $stmt->execute([':nombre'=>$name, ':user_id'=>$userId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function approveLeaderRequest($requestId)
    {
        $req = $this->getLeaderRequestById($requestId);
        if (!$req || $req['status'] !== 'pending') return false;

        $this->createLiderForUser($req['user_id'], $req['name']);

        return $this->setLeaderRequestStatus($requestId, 'success');
    }    

    public function isAdmin($userId)
    {
        $user = $this->findById($userId);
        if (!$user) return false;
        $adminEmail = 'admin@admin.com';
        return isset($user['email']) && strtolower($user['email']) === strtolower($adminEmail);
    }

    public function removeLiderByUserId($userId)
    {
        $stmt = $this->db->prepare('DELETE FROM lider WHERE user_id = :uid');
        return $stmt->execute([':uid' => $userId]);
    }
}
