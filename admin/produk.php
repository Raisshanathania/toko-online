<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}

// Handle delete product
if (isset($_GET['hapus'])) {
    $id_produk = $_GET['hapus'];
    $koneksi->query("DELETE FROM produk WHERE id_produk='$id_produk'");
    echo "<script>alert('Produk berhasil dihapus');</script>";
    echo "<script>location='produk.php';</script>";
}

// Pagination settings
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$total_result = $koneksi->query("SELECT COUNT(*) as total FROM produk");
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

// Get product data with pagination
$ambil = $koneksi->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT $limit OFFSET $offset");

// Handle add/edit product
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $berat = $_POST['berat'];
    $deskripsi = $_POST['deskripsi'];
    
    // Handle file upload dengan validasi
    if (!empty($_FILES['foto']['name'])) {
        // Validasi file upload
        $nama_foto = $_FILES['foto']['name'];
        $lokasi_foto = $_FILES['foto']['tmp_name'];
        $tipe_foto = $_FILES['foto']['type'];
        $ukuran_foto = $_FILES['foto']['size'];
        
        // Validasi tipe file
        $tipe_yang_diizinkan = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
        if (!in_array($tipe_foto, $tipe_yang_diizinkan)) {
            echo "<script>alert('Tipe file tidak diizinkan. Hanya file JPG, JPEG, PNG, dan GIF yang diizinkan.');</script>";
            echo "<script>location='produk.php';</script>";
            exit();
        }
        
        // Validasi ukuran file (maks 2MB)
        if ($ukuran_foto > 2000000) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB.');</script>";
            echo "<script>location='produk.php';</script>";
            exit();
        }
        
        // Generate nama file unik untuk mencegah konflik
        $ekstensi = pathinfo($nama_foto, PATHINFO_EXTENSION);
        $nama_foto_unik = uniqid() . '.' . $ekstensi;
        
        // Pindahkan file ke direktori tujuan
        if (move_uploaded_file($lokasi_foto, "../assets/img/".$nama_foto_unik)) {
            if (isset($_POST['id_produk'])) {
                // Update with new photo
                $id_produk = $_POST['id_produk'];
                $koneksi->query("UPDATE produk SET nama_produk='$nama', harga_produk='$harga', berat_produk='$berat', 
                                foto_produk='$nama_foto_unik', deskripsi_produk='$deskripsi' WHERE id_produk='$id_produk'");
            } else {
                // Add new product
                $koneksi->query("INSERT INTO produk (nama_produk, harga_produk, berat_produk, foto_produk, deskripsi_produk) 
                                VALUES ('$nama', '$harga', '$berat', '$nama_foto_unik', '$deskripsi')");
            }
        } else {
            echo "<script>alert('Gagal mengupload file.');</script>";
            echo "<script>location='produk.php';</script>";
            exit();
        }
    } else {
        // Update without changing photo
        if (isset($_POST['id_produk'])) {
            $id_produk = $_POST['id_produk'];
            $koneksi->query("UPDATE produk SET nama_produk='$nama', harga_produk='$harga', berat_produk='$berat', 
                            deskripsi_produk='$deskripsi' WHERE id_produk='$id_produk'");
        } else {
            // Add new product without photo
            $koneksi->query("INSERT INTO produk (nama_produk, harga_produk, berat_produk, deskripsi_produk) 
                            VALUES ('$nama', '$harga', '$berat', '$deskripsi')");
        }
    }
    
    echo "<script>alert('Data produk berhasil disimpan');</script>";
    echo "<script>location='produk.php';</script>";
}

// Get product data for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_produk = $_GET['edit'];
    $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
    $edit_data = $ambil->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Rumah Fashion</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pembelian.php">Pembelian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manajemen Produk</h2>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5><?php echo $edit_data ? 'Edit Produk' : 'Tambah Produk'; ?></h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_produk" value="<?php echo $edit_data['id_produk']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="<?php echo $edit_data ? $edit_data['nama_produk'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" 
                               value="<?php echo $edit_data ? $edit_data['harga_produk'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="berat" class="form-label">Berat (gram)</label>
                        <input type="number" class="form-control" id="berat" name="berat" 
                               value="<?php echo $edit_data ? $edit_data['berat_produk'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Produk</label>
                        <?php if ($edit_data && $edit_data['foto_produk']): ?>
                            <div class="mb-2">
                                <img src="../assets/img/<?php echo $edit_data['foto_produk']; ?>" alt="" width="100">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="foto" name="foto">
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?php echo $edit_data ? $edit_data['deskripsi_produk'] : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <?php echo $edit_data ? 'Update Produk' : 'Simpan Produk'; ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="produk.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5>Daftar Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Berat</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ambil = $koneksi->query("SELECT * FROM produk");
                            $nomor = 1;
                            while ($pecah = $ambil->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td><?php echo $pecah['nama_produk']; ?></td>
                                <td>Rp <?php echo number_format($pecah['harga_produk']); ?></td>
                                <td><?php echo $pecah['berat_produk']; ?> gram</td>
                                <td>
                                    <img src="../assets/img/<?php echo $pecah['foto_produk']; ?>" alt="" width="50">
                                </td>
                                <td>
                                    <a href="produk.php?edit=<?php echo $pecah['id_produk']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="produk.php?hapus=<?php echo $pecah['id_produk']; ?>" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php $nomor++; endwhile; ?>
                        </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>