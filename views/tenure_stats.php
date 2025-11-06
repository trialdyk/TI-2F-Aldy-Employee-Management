<?php
/**
 * FILE: views/tenure_stats.php
 * FUNGSI: Menampilkan jumlah karyawan berdasarkan kelompok masa kerja
 */

include 'views/header.php';
?>

<main class="main-content">
    <h2>Statistik Karyawan Berdasarkan Masa Kerja</h2>
    <p style="margin-bottom: 2rem; color: #666;">
        Karyawan dikelompokkan berdasarkan lama mereka bekerja di perusahaan.
    </p>

    <?php if ($stats->rowCount() > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kelompok Masa Kerja</th>
                    <th>Jumlah Karyawan</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['tenure_group']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['employee_count']); ?> orang</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-error">Tidak ada data untuk ditampilkan.</div>
    <?php endif; ?>

    <div style="margin-top: 2rem; padding: 1rem; background: #e7f3ff; border-radius: 5px;">
        <strong>Informasi:</strong>
        Data ini di-generate secara real-time menggunakan fungsi <code>COUNT()</code>, <code>CASE WHEN</code>, dan <code>GROUP BY</code> untuk mengkategorikan karyawan.
    </div>
</main>

<?php include 'views/footer.php'; ?>
