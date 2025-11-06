<?php
/**
 * FILE: models/EmployeeModel.php
 * FUNGSI: Berisi semua operasi database untuk tabel employees
 */

class EmployeeModel {
    private $conn;
    private $table_name = "employees";

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // METHOD 1: Read semua employees
    public function getAllEmployees() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD BARU UNTUK PENCARIAN (TUGAS 2)
    public function searchEmployees($searchTerm) {
        $query = "SELECT * FROM " . $this->table_name . "
                  WHERE first_name ILIKE :term
                  OR last_name ILIKE :term
                  OR department ILIKE :term
                  OR CONCAT(first_name, ' ', last_name) ILIKE :term
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        // Bind parameter dengan wildcard untuk pencarian parsial
        $searchTerm = "%{$searchTerm}%";
        $stmt->bindParam(":term", $searchTerm);

        $stmt->execute();
        return $stmt;
    }

    // METHOD 2: Create employee baru
    public function createEmployee($data) {
        $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, email, department, position, salary, hire_date) VALUES (:first_name, :last_name, :email, :department, :position, :salary, :hire_date)";

        $stmt = $this->conn->prepare($query);

        // Bind parameters untuk keamanan (mencegah SQL injection)
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);

        return $stmt->execute();
    }

    // METHOD 3: Update employee
    public function updateEmployee($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET first_name = :first_name, last_name = :last_name, email = :email, department = :department, position = :position, salary = :salary, hire_date = :hire_date WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);

        return $stmt->execute();
    }

    // METHOD 4: Delete employee
    public function deleteEmployee($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // METHOD 5: Get single employee by ID
    public function getEmployeeById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 6: Get data dari VIEW employee_summary
    public function getEmployeeSummary() {
        $query = "SELECT * FROM employee_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 7: Get data dari VIEW department_stats
    public function getDepartmentStats() {
        $query = "SELECT * FROM department_stats";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 8: Get data dari MATERIALIZED VIEW dashboard_summary
    public function getDashboardSummary() {
        $query = "SELECT * FROM dashboard_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 9: Refresh materialized view
    public function refreshDashboard() {
        $query = "REFRESH MATERIALIZED VIEW dashboard_summary";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute();
    }

    // TUGAS 1.1: Statistik Gaji per Departemen
    public function getSalaryStats() {
        $query = "SELECT
                    department,
                    AVG(salary) as avg_salary,
                    MAX(salary) as max_salary,
                    MIN(salary) as min_salary
                  FROM " . $this->table_name . "
                  GROUP BY department
                  ORDER BY department";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // TUGAS 1.2: Statistik Masa Kerja
    public function getTenureStats() {
        $query = "SELECT
                    tenure_group,
                    COUNT(*) as employee_count
                  FROM (
                    SELECT
                        CASE
                            WHEN (CURRENT_DATE - hire_date) < 365 THEN 'Junior (< 1 tahun)'
                            WHEN (CURRENT_DATE - hire_date) BETWEEN 365 AND 1095 THEN 'Middle (1-3 tahun)'
                            ELSE 'Senior (> 3 tahun)'
                        END as tenure_group
                    FROM " . $this->table_name . "
                  ) as sub
                  GROUP BY tenure_group
                  ORDER BY
                    CASE
                        WHEN tenure_group = 'Junior (< 1 tahun)' THEN 1
                        WHEN tenure_group = 'Middle (1-3 tahun)' THEN 2
                        ELSE 3
                    END";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // TUGAS 1.3: Ringkasan Karyawan
    public function getEmployeeOverview() {
        $query = "SELECT
                    COUNT(*) as total_employees,
                    SUM(salary) as total_monthly_salary,
                    AVG(CURRENT_DATE - hire_date) / 365.25 as avg_tenure_years
                  FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
