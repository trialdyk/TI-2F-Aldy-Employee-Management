<?php
/**
 * FILE: views/employee_overview.php
 * FUNGSI: Menampilkan ringkasan data karyawan secara keseluruhan
 */

include 'views/header.php';
?>

<main class="main-content">
    <h2>Ringkasan Karyawan</h2>
    <p style="margin-bottom: 2rem; color: #666;">
        Ringkasan data umum dari seluruh karyawan yang terdaftar.
    </p>

    <?php if ($overview): ?>
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Karyawan</h3>
                <div class="number"><?php echo $overview['total_employees']; ?></div>
            </div>
            <div class="card">
                <h3>Total Gaji per Bulan</h3>
                <div class="number">Rp <?php echo number_format($overview['total_monthly_salary'], 0, ',', '.'); ?></div>
            </div>
            <div class="card">
                <h3>Rata-rata Masa Kerja</h3>
                <div class="number"><?php echo number_format($overview['avg_tenure_years'], 1, ',', '.'); ?> tahun</div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-error">Tidak ada data untuk ditampilkan.</div>
    <?php endif; ?>

    <div style="margin-top: 2rem; padding: 1rem; background: #e7f3ff; border-radius: 5px;">
        <strong>Informasi:</strong>
        Data ini di-generate secara real-time menggunakan fungsi agregat <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code> pada seluruh data di tabel <code>employees</code>.
    </div>
</main>

<?php include 'views/footer.php'; ?>
