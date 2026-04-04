<?php

class Role
{
    public function all(): array
    {
        $db = Database::getConnection();
        return $db->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
    }

    public function create(string $name, string $description): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO roles (name, description) VALUES (:name, :description)');
        return $stmt->execute(['name' => $name, 'description' => $description]);
    }
}
