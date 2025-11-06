-- TUGAS 2.1: FUNGSI TABEL UNTUK MENCARI KARYAWAN BERDASARKAN RENTANG GAJI
CREATE OR REPLACE FUNCTION get_employees_by_salary_range(min_val INT, max_val INT)
RETURNS TABLE (
    id INT,
    full_name VARCHAR,
    department VARCHAR,
    position VARCHAR,
    salary INT
) AS $$
BEGIN
    RETURN QUERY
    SELECT
        e.id,
        CONCAT(e.first_name, ' ', e.last_name)::VARCHAR AS full_name,
        e.department,
        e.position,
        e.salary
    FROM
        employees e
    WHERE
        e.salary BETWEEN min_val AND max_val
    ORDER BY
        e.salary DESC;
END;
$$ LANGUAGE plpgsql;

-- TUGAS 2.2: FUNGSI TABEL UNTUK RINGKASAN STATISTIK DEPARTEMEN
CREATE OR REPLACE FUNCTION get_department_summary()
RETURNS TABLE (
    department VARCHAR,
    employee_count BIGINT,
    avg_salary NUMERIC,
    total_budget BIGINT
) AS $$
BEGIN
    RETURN QUERY
    SELECT
        d.department,
        COUNT(d.id) AS employee_count,
        TRUNC(AVG(d.salary))::NUMERIC AS avg_salary,
        SUM(d.salary)::BIGINT AS total_budget
    FROM
        employees d
    GROUP BY
        d.department
    ORDER BY
        d.department;
END;
$$ LANGUAGE plpgsql;
