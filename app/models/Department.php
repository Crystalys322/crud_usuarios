<?php

class Department
{
    public function all(): array
    {
        $db = Database::getConnection();
        return $db->query('SELECT * FROM departments ORDER BY id ASC')->fetchAll();
    }

    public function create(string $name, string $manager): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO departments (name, manager) VALUES (:name, :manager)');
        return $stmt->execute(['name' => $name, 'manager' => $manager]);
    }
}
