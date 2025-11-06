<?php
/**
 * FILE: views/department_summary.php
 * FUNGSI: Menampilkan ringkasan statistik departemen dari fungsi tabel get_department_summary().
 */

include 'views/header.php';
?>

<main class="main-content">
    <h2>Ringkasan Statistik Departemen (dari Fungsi Tabel)</h2>
    <p style="margin-bottom: 2rem; color: #666;">
        Data berikut dihasilkan oleh fungsi tabel PostgreSQL <code>get_department_summary()</code>.
    </p>

    <?php if ($summary->rowCount() > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Departemen</th>
                    <th>Jumlah Karyawan</th>
                    <th>Gaji Rata-rata</th>
                    <th>Total Budget Gaji</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $summary->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                        <td style="text-align: center;"><?php echo htmlspecialchars($row['employee_count']); ?></td>
                        <td><strong>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></strong></td>
                        <td><strong>Rp <?php echo number_format($row['total_budget'], 0, ',', '.'); ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-error">Tidak ada data ringkasan departemen untuk ditampilkan. Pastikan fungsi <code>get_department_summary()</code> ada di database.</div>
    <?php endif; ?>
</main>

<?php include 'views/footer.php'; ?>
