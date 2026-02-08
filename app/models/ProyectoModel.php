<?php
require_once __DIR__ . '/Database.php';

class ProyectoModel
{
    protected $db;
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all($limit = 10, $offset = 0)
    {
        $stmt = $this->db->prepare('SELECT * FROM proyecto ORDER BY fecha_creacion DESC LIMIT :lim OFFSET :off');
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count()
    {
        $stmt = $this->db->query('SELECT COUNT(*) as c FROM proyecto');
        return (int)$stmt->fetchColumn();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM proyecto WHERE id_proyecto = :id');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $nombre = $data['nombre'] ?? null;
        $descripcion = $data['descripcion'] ?? null;
        $id_lider = $data['id_lider'] ?? null;
        $estado = $data['estado'] ?? 'Pendiente';
        $fecha_inicio = $data['fecha_inicio'] ?? null;
        $fecha_fin = $data['fecha_fin'] ?? null;

        if (empty($nombre)) return false;
        // Si no se proporcionó un líder válido, intentar obtener cualquiera disponible
        if (empty($id_lider) || !$this->getLider($id_lider)) {
            $row = $this->db->query('SELECT id_lider FROM lider LIMIT 1')->fetch();
            if ($row && !empty($row['id_lider'])) {
                $id_lider = $row['id_lider'];
            } else {
                // No hay líderes en la BD: no se puede crear proyecto por FK
                return false;
            }
        }

        $stmt = $this->db->prepare('INSERT INTO proyecto (nombre, descripcion, id_lider, estado, fecha_inicio, fecha_fin) VALUES (:nombre,:descripcion,:id_lider,:estado,:fecha_inicio,:fecha_fin)');
        try {
            return $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':id_lider' => $id_lider,
                ':estado' => $estado,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($id, $data)
    {
        $nombre = $data['nombre'] ?? null;
        $descripcion = $data['descripcion'] ?? null;
        $id_lider = $data['id_lider'] ?? null;
        $estado = $data['estado'] ?? 'Pendiente';
        $fecha_inicio = $data['fecha_inicio'] ?? null;
        $fecha_fin = $data['fecha_fin'] ?? null;

        if (empty($nombre)) return false;

        if (empty($id_lider) || !$this->getLider($id_lider)) {
            $row = $this->db->query('SELECT id_lider FROM lider LIMIT 1')->fetch();
            if ($row && !empty($row['id_lider'])) {
                $id_lider = $row['id_lider'];
            } else {
                return false;
            }
        }

        $stmt = $this->db->prepare('UPDATE proyecto SET nombre=:nombre, descripcion=:descripcion, id_lider=:id_lider, estado=:estado, fecha_inicio=:fecha_inicio, fecha_fin=:fecha_fin WHERE id_proyecto=:id');
        try {
            return $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':id_lider' => $id_lider,
                ':estado' => $estado,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin,
                ':id' => $id,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM proyecto WHERE id_proyecto = :id');
        return $stmt->execute([':id'=>$id]);
    }

    // Relaciones
    public function getLider($id_lider)
    {
        $stmt = $this->db->prepare('SELECT * FROM lider WHERE id_lider = :id_lider LIMIT 1');
        $stmt->execute([':id_lider' => $id_lider]);
        return $stmt->fetch();
    }

    public function getLiderByProyecto($id_proyecto)
    {
        $stmt = $this->db->prepare('SELECT l.* FROM lider l JOIN proyecto p ON p.id_lider = l.id_lider WHERE p.id_proyecto = :id LIMIT 1');
        $stmt->execute([':id' => $id_proyecto]);
        return $stmt->fetch();
    }

    public function getEmpleados($id_proyecto)
    {
        $stmt = $this->db->prepare('SELECT e.* FROM empleado e JOIN empleado_proyecto ep ON e.id_empleado = ep.id_empleado WHERE ep.id_proyecto = :id');
        $stmt->execute([':id' => $id_proyecto]);
        return $stmt->fetchAll();
    }

    public function assignEmpleado($id_proyecto, $id_empleado)
    {
        $stmt = $this->db->prepare('INSERT INTO empleado_proyecto (id_empleado, id_proyecto) VALUES (:id_empleado, :id_proyecto)');
        try {
            return $stmt->execute([':id_empleado' => $id_empleado, ':id_proyecto' => $id_proyecto]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function unassignEmpleado($id_proyecto, $id_empleado)
    {
        $stmt = $this->db->prepare('DELETE FROM empleado_proyecto WHERE id_empleado = :id_empleado AND id_proyecto = :id_proyecto');
        return $stmt->execute([':id_empleado' => $id_empleado, ':id_proyecto' => $id_proyecto]);
    }

    // Listados auxiliares
    public function listAllEmpleados()
    {
        $stmt = $this->db->query('SELECT id_empleado, nombre, cargo FROM empleado ORDER BY nombre');
        return $stmt->fetchAll();
    }

    public function listAllLideres()
    {
        $stmt = $this->db->query('SELECT id_lider, nombre FROM lider ORDER BY nombre');
        return $stmt->fetchAll();
    }

    public function setEstado($id_proyecto, $estado)
    {
        $stmt = $this->db->prepare('UPDATE proyecto SET estado = :estado WHERE id_proyecto = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $id_proyecto]);
    }

    public function createLider($nombre)
    {
        $stmt = $this->db->prepare('INSERT INTO lider (nombre) VALUES (:nombre)');
        return $stmt->execute([':nombre' => $nombre]);
    }

    public function createEmpleado($nombre, $cargo = null)
    {
        $stmt = $this->db->prepare('INSERT INTO empleado (nombre, cargo) VALUES (:nombre, :cargo)');
        return $stmt->execute([':nombre' => $nombre, ':cargo' => $cargo]);
    }

    // Tareas
    public function createTarea($id_proyecto, $id_empleado, $descripcion, $fecha_limite = null)
    {
        $stmt = $this->db->prepare('INSERT INTO tarea (descripcion, id_proyecto, id_empleado, estado, fecha_limite) VALUES (:descripcion, :id_proyecto, :id_empleado, :estado, :fecha_limite)');
        return $stmt->execute([':descripcion' => $descripcion, ':id_proyecto'=>$id_proyecto, ':id_empleado'=>$id_empleado, ':estado'=>'Pendiente', ':fecha_limite'=>$fecha_limite]);
    }

    public function listTareasByProyecto($id_proyecto)
    {
        $stmt = $this->db->prepare('SELECT t.*, e.nombre as empleado_nombre FROM tarea t LEFT JOIN empleado e ON t.id_empleado = e.id_empleado WHERE t.id_proyecto = :id_proyecto ORDER BY t.fecha_creacion DESC');
        $stmt->execute([':id_proyecto' => $id_proyecto]);
        return $stmt->fetchAll();
    }

    public function listTareasByEmpleado($id_empleado)
    {
        $stmt = $this->db->prepare('SELECT t.*, p.nombre as proyecto_nombre FROM tarea t LEFT JOIN proyecto p ON t.id_proyecto = p.id_proyecto WHERE t.id_empleado = :id_empleado ORDER BY t.fecha_creacion DESC');
        $stmt->execute([':id_empleado' => $id_empleado]);
        return $stmt->fetchAll();
    }

    public function setTareaEstado($id_tarea, $estado)
    {
        $stmt = $this->db->prepare('UPDATE tarea SET estado = :estado WHERE id_tarea = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $id_tarea]);
    }

    public function getTareaById($id_tarea)
    {
        $stmt = $this->db->prepare('SELECT * FROM tarea WHERE id_tarea = :id LIMIT 1');
        $stmt->execute([':id' => $id_tarea]);
        return $stmt->fetch();
    }

    public function isUserLiderOfProyecto($user_id, $id_proyecto)
    {
        try {
            $stmt = $this->db->prepare('SELECT 1 FROM lider l JOIN proyecto p ON p.id_lider = l.id_lider WHERE p.id_proyecto = :id AND l.user_id = :uid LIMIT 1');
            $stmt->execute([':id' => $id_proyecto, ':uid' => $user_id]);
            return (bool)$stmt->fetchColumn();
        } catch (PDOException $e) {
            // Si la columna user_id no existe o hay otro problema en la BD,
            // evitamos que la app muera; consideramos que el usuario no es líder.
            return false;
        }
    }

    public function getEmpleadoByUserId($user_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM empleado WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetch();
    }

    public function deleteEmpleado($id_empleado)
    {
        try {
            $this->db->beginTransaction();
            // quitar asignaciones a proyectos
            $stmt = $this->db->prepare('DELETE FROM empleado_proyecto WHERE id_empleado = :id');
            $stmt->execute([':id' => $id_empleado]);
            // desasignar en tareas (poner NULL)
            $stmt = $this->db->prepare('UPDATE tarea SET id_empleado = NULL WHERE id_empleado = :id');
            $stmt->execute([':id' => $id_empleado]);
            // borrar registro de empleado
            $stmt = $this->db->prepare('DELETE FROM empleado WHERE id_empleado = :id');
            $stmt->execute([':id' => $id_empleado]);
            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
