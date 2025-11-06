<?php
/**
 * FILE: views/salary_range_search.php
 * FUNGSI: Form dan hasil pencarian karyawan berdasarkan rentang gaji menggunakan fungsi tabel.
 */

include 'views/header.php';
?>

<main class="main-content">
    <h2>Cari Karyawan Berdasarkan Rentang Gaji</h2>
    <p style="margin-bottom: 1rem; color: #666;">
        Fitur ini menggunakan fungsi tabel PostgreSQL <code>get_employees_by_salary_range()</code>.
    </p>

    <!-- Form Pencarian -->
    <form method="GET" action="index.php" class="form-group" style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
        <input type="hidden" name="action" value="salary_range_search">
        <div style="display: flex; gap: 1rem; align-items: flex-end;">
            <div style="flex: 1;">
                <label for="min_salary" class="form-label">Gaji Minimum</label>
                <input type="number" name="min_salary" class="form-input" placeholder="Contoh: 3000000" value="<?php echo isset($min_salary) ? htmlspecialchars($min_salary) : ''; ?>" required>
            </div>
            <div style="flex: 1;">
                <label for="max_salary" class="form-label">Gaji Maksimum</label>
                <input type="number" name="max_salary" class="form-input" placeholder="Contoh: 7000000" value="<?php echo isset($max_salary) ? htmlspecialchars($max_salary) : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <!-- Hasil Pencarian -->
    <?php if ($employees !== null): ?>
        <h3 style="margin-top: 2rem;">Hasil Pencarian</h3>
        <?php if ($employees->rowCount() > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Departemen</th>
                        <th>Posisi</th>
                        <th>Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $employees->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo htmlspecialchars($row['position']); ?></td>
                            <td><strong>Rp <?php echo number_format($row['salary'], 0, ',', '.'); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                <strong>Total Ditemukan:</strong> <?php echo $employees->rowCount(); ?> karyawan
            </div>
        <?php else: ?>
            <div class="alert alert-error" style="margin-top: 1rem;">
                Tidak ada karyawan yang ditemukan dalam rentang gaji Rp <?php echo number_format($min_salary, 0, ',', '.'); ?> - Rp <?php echo number_format($max_salary, 0, ',', '.'); ?>.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include 'views/footer.php'; ?>
