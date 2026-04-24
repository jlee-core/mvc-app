<?php
// models/UserModel.php

require_once __DIR__ . '/../config/db.php';

class UserModel
{

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT e.id, e.name,
        d.name AS department_name,
        p.name AS project_name, r.name AS role_name
        FROM employees e JOIN departments d ON e.department_id = d.id
        JOIN employee_project_roles epr ON e.id = epr.employee_id
        JOIN projects p ON epr.project_id = p.id
        JOIN roles r ON epr.role_id = r.id
        ORDER BY e.id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
