<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}

// Handle update order status
if (isset($_POST['update_status'])) {
    $id_pembelian = $_POST['id_pembelian'];
    $status = $_POST['status'];
    
    // Update status
    $koneksi->query("UPDATE pembelian SET status_pembelian='$status' WHERE id_pembelian='$id_pembelian'");
    
    // Kirim notifikasi email ke pelanggan
    include '../notifikasi.php';
    include '../email_config.php';
    
    // Dapatkan data pelanggan dan pesanan
    $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                              WHERE pembelian.id_pembelian='$id_pembelian'");
    $pecah = $ambil->fetch_assoc();
    
    if ($pecah) {
        kirimNotifikasiStatusPesanan($id_pembelian, $pecah['email_pelanggan'], $pecah['nama_pelanggan'], $status);
    }
    
    echo "<script>alert('Status pembelian berhasil diupdate');</script>";
    echo "<script>location='pembelian.php';</script>";
}

// Check if filtering by status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Pagination settings
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
if (!empty($status_filter)) {
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                                    WHERE pembelian.status_pembelian='$status_filter'");
} else {
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan");
}
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

// Get order data with pagination
if (!empty($status_filter)) {
    $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                             WHERE pembelian.status_pembelian='$status_filter'
                             ORDER BY pembelian.id_pembelian DESC LIMIT $limit OFFSET $offset");
} else {
    $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                             ORDER BY pembelian.id_pembelian DESC LIMIT $limit OFFSET $offset");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembelian - Rumah Fashion</title>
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
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pembelian.php">Pembelian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manajemen Pembelian</h2>
        
        <div class="card">
            <div class="card-header">
                <h5>Daftar Pembelian</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($status_filter)): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Menampilkan pembelian dengan status: <strong><?php echo ucfirst($status_filter); ?></strong>
                    <a href="pembelian.php" class="btn btn-sm btn-outline-primary ms-3">Tampilkan Semua</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($pecah = $ambil->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td><?php echo $pecah['nama_pelanggan']; ?></td>
                                <td><?php echo date("d F Y", strtotime($pecah['tanggal_pembelian'])); ?></td>
                                <td>Rp <?php echo number_format($pecah['total_pembelian']); ?></td>
                                <td>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="id_pembelian" value="<?php echo $pecah['id_pembelian']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $pecah['status_pembelian'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="diproses" <?php echo $pecah['status_pembelian'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                            <option value="dikirim" <?php echo $pecah['status_pembelian'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                            <option value="selesai" <?php echo $pecah['status_pembelian'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                        </select>
                                        <input type="hidden" name="update_status">
                                    </form>
                                </td>
                                <td>
                                    <a href="detail_pembelian.php?id=<?php echo $pecah['id_pembelian']; ?>" class="btn btn-info btn-sm">Detail</a>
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