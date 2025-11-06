<?php
/**
 * FILE: views/salary_stats.php
 * FUNGSI: Menampilkan statistik gaji (rata-rata, min, max) per departemen
 */

include 'views/header.php';
?>

<main class="main-content">
    <h2>Statistik Gaji per Departemen</h2>
    <p style="margin-bottom: 2rem; color: #666;">
        Menampilkan rata-rata, gaji tertinggi, dan gaji terendah untuk setiap departemen.
    </p>

    <?php if ($stats->rowCount() > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Departemen</th>
                    <th>Gaji Rata-rata</th>
                    <th>Gaji Tertinggi</th>
                    <th>Gaji Terendah</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                        <td><strong>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></strong></td>
                        <td>Rp <?php echo number_format($row['max_salary'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['min_salary'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-error">Tidak ada data untuk ditampilkan.</div>
    <?php endif; ?>

    <div style="margin-top: 2rem; padding: 1rem; background: #e7f3ff; border-radius: 5px;">
        <strong>Informasi:</strong>
        Data ini di-generate secara real-time dari tabel <code>employees</code> menggunakan fungsi agregat <code>AVG()</code>, <code>MAX()</code>, <code>MIN()</code>, dan klausa <code>GROUP BY</code>.
    </div>
</main>

<?php include 'views/footer.php'; ?>
