<?php 
include('koneksi.php');

// Pastikan parameter ID dikirim melalui metode GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Gunakan prepared statement untuk keamanan
    $query = "DELETE FROM pengguna WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                'STATUS' => 'BERHASIL',
                'PESAN' => 'DATA PENGGUNA BERHASIL DIHAPUS',
                'DATA' => []
            ]);
        } else {
            echo json_encode([
                'STATUS' => 'GAGAL',
                'PESAN' => 'GAGAL MENJALANKAN PERINTAH DELETE',
                'DATA' => []
            ]);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo json_encode([
            'STATUS' => 'GAGAL',
            'PESAN' => 'GAGAL MENYIAPKAN QUERY',
            'DATA' => []
        ]);
    }
} else {
    echo json_encode([
        'STATUS' => 'GAGAL',
        'PESAN' => 'PARAMETER ID TIDAK DITEMUKAN',
        'DATA' => []
    ]);
}

mysqli_close($conn);
?>
