SELECT e.name, p.name, r.name
FROM employee_project_roles epr
JOIN employees e ON e.id = epr.employee_id
JOIN projects p ON p.id = epr.project_id
JOIN roles r ON r.id = epr.role_id;


// 社員id,社員名,部署名
SELECT e.id, e.name, d.name AS department_name
FROM employees e
LEFT JOIN departments d ON e.department_id = d.id;

// 社員id,社員名,部署名, 持っているプロジェクト名
SELECT e.id, e.name, d.name AS department_name,
p.name AS project_name
FROM employees e
JOIN departments d ON e.department_id = d.id
JOIN employee_project_roles epr ON e.id = epr.employee_id
JOIN projects p ON epr.project_id = p.id;

// 社員id,社員名,部署名, プロジェクト名, プロジェクトごとの役職(プロジェクトと役職がnull可能)
SELECT e.id, e.name, d.name AS department_name,
p.name AS project_name,
r.name AS role_name
FROM employees e
JOIN departments d ON e.department_id = d.id
JOIN employee_project_roles epr ON e.id = epr.employee_id
JOIN projects p ON epr.project_id = p.id
JOIN roles r ON epr.role_id = r.id;