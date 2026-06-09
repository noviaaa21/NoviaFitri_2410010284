<?php
session_start();
include 'koneksi.php';

// Proteksi keamanan: hanya admin yang bisa mencetak laporan
if ($_SESSION['role'] != 'admin') {
    echo "<script>
            alert('Akses Ditolak!');
            window.close();
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pengaduan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    @media print {
        .btn-print {
            display: none;
        }
    }
    </style>
</head>

<body class="bg-white">

    <div class="container mt-5">

        <!-- Header -->
        <div class="text-center mb-4">

            <h2>LAPORAN DATA PENGADUAN MASYARAKAT</h2>

            <p>Pemerintah Desa / Kota Banjarmasin</p>

            <hr>

        </div>

        <!-- Tabel -->
        <table class="table table-bordered table-sm align-middle">

            <thead class="table-light">

                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="20%">Nama Pelapor</th>
                    <th width="45%">Isi Laporan</th>
                    <th width="15%" class="text-center">Status</th>
                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                $query = mysqli_query($koneksi, "
                    SELECT 
                        tb_pengaduan.*, 
                        tb_user.nama_lengkap
                    FROM tb_pengaduan
                    INNER JOIN tb_user 
                        ON tb_pengaduan.id_user = tb_user.id_user
                    ORDER BY tgl_pengaduan DESC
                ");

                while ($row = mysqli_fetch_array($query)) {
                ?>

                <tr>

                    <!-- Nomor -->
                    <td class="text-center">
                        <?php echo $no++; ?>
                    </td>

                    <!-- Tanggal -->
                    <td>
                        <?php echo date('d M Y', strtotime($row['tgl_pengaduan'])); ?>
                    </td>

                    <!-- Nama -->
                    <td>
                        <?php echo $row['nama_lengkap']; ?>
                    </td>

                    <!-- Isi Laporan -->
                    <td>
                        <?php echo $row['isi_laporan']; ?>
                    </td>

                    <!-- Status -->
                    <td class="text-center">

                        <?php
                            if ($row['status'] == 'pending') {

                                echo '<span class="badge bg-warning text-dark">Pending</span>';

                            } elseif ($row['status'] == 'proses') {

                                echo '<span class="badge bg-primary">Proses</span>';

                            } elseif ($row['status'] == 'selesai') {

                                echo '<span class="badge bg-success">Selesai</span>';
                            }
                            ?>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

        <!-- Tanda Tangan -->
        <div class="row mt-5">

            <div class="col-8"></div>

            <div class="col-4 text-center">

                <p>
                    Banjarmasin,
                    <?php echo date('d-m-Y'); ?>
                </p>

                <br><br><br>

                <p>
                    <strong>Administrator</strong>
                </p>

            </div>

        </div>

        <!-- Tombol Print -->
        <div class="text-center mt-4 btn-print">

            <button onclick="window.print()" class="btn btn-success">
                Cetak Dokumen
            </button>

        </div>

    </div>

</body>

</html>