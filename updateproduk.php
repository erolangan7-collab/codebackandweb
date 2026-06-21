<?php
include('koneksi.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';
    $currentGambar = $_POST['current_gambar'] ?? null; 

    $gambar = $currentGambar; 
    $uploadFileDir = './uploads/';

    if (!is_dir($uploadFileDir)) {
        if (!mkdir($uploadFileDir, 0777, true)) {
            echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'Gagal membuat direktori uploads.', 'DATA' => []]);
            exit();
        }
    }

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['gambar']['tmp_name'];
        $fileName = $_FILES['gambar']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');

        if (in_array($fileExtension, $allowedfileExtensions)) {
            
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $gambar = $newFileName; 

                
                if ($currentGambar && file_exists($uploadFileDir . $currentGambar)) {
                    unlink($uploadFileDir . $currentGambar); 
                }
            } else {
                echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'Gagal memindahkan file gambar yang baru diunggah.', 'DATA' => []]);
                exit();
            }
        } else {
            echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'Jenis file tidak valid. Hanya JPG, JPEG, PNG, GIF yang diizinkan.', 'DATA' => []]);
            exit();
        }
    }

    $query = "UPDATE produk SET nama=?, harga=?, stok=?, gambar=? WHERE id=?";

    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, 'sdisi', $nama, $harga, $stok, $gambar, $id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['STATUS' => 'BERHASIL', 'PESAN' => 'DATA PRODUK BERHASIL DIUPDATE', 'DATA' => []]);
        } else {
            echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'DATA PRODUK GAGAL DIUPDATE: ' . mysqli_stmt_error($stmt), 'DATA' => []]);
        }
        mysqli_stmt_close($stmt); 
    } else {
        echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'MASALAH KONEKSI ATAU PREPARE STATEMENT GAGAL: ' . mysqli_error($conn), 'DATA' => []]);
    }
    mysqli_close($conn); 
} else {
    echo json_encode(['STATUS' => 'GAGAL', 'PESAN' => 'Metode permintaan tidak valid.', 'DATA' => []]);
}
?>

