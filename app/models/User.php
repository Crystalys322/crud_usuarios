<?php

class User
{
    public function all(): array
    {
        $db = Database::getConnection();
        $sql = 'SELECT u.id, u.full_name, u.email, u.status, r.name AS role_name, d.name AS department_name
                FROM users u
                LEFT JOIN roles r ON r.id = u.role_id
                LEFT JOIN departments d ON d.id = u.department_id
                ORDER BY u.id DESC';
        return $db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO users (full_name, email, password, role_id, department_id, status)
                              VALUES (:full_name, :email, :password, :role_id, :department_id, :status)');
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $db = Database::getConnection();
        $data['id'] = $id;
        $stmt = $db->prepare('UPDATE users
                              SET full_name = :full_name,
                                  email = :email,
                                  role_id = :role_id,
                                  department_id = :department_id,
                                  status = :status
                              WHERE id = :id');
        return $stmt->execute($data);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute(['password' => $password, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        $db = Database::getConnection();
        return (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
