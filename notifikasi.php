<?php
// File: notifikasi.php

// Fungsi untuk mengirim notifikasi email (simulasi)
function kirimEmailNotifikasi($email_penerima, $nama_penerima, $subjek, $pesan) {
    // Dalam lingkungan produksi, di sini akan digunakan library seperti PHPMailer
    // Untuk saat ini, kita hanya akan mencatat notifikasi ke file log
    
    $log_entry = date('Y-m-d H:i:s') . " | EMAIL | Kepada: $email_penerima | Subjek: $subjek | Pesan: $pesan\n";
    file_put_contents('notifikasi.log', $log_entry, FILE_APPEND | LOCK_EX);
    
    return true;
}

// Fungsi untuk mengirim notifikasi status pesanan
function kirimNotifikasiStatusPesanan($id_pembelian, $email_pelanggan, $nama_pelanggan, $status) {
    $subjek = EMAIL_SUBJECT_STATUS . $id_pembelian;
    
    // Format pesan berdasarkan status
    switch($status) {
        case 'pending':
            $pesan = "Halo $nama_pelanggan,\n\nPesanan Anda dengan ID #$id_pembelian saat ini berstatus Menunggu Pembayaran.\n\nSilakan lakukan pembayaran sesuai instruksi yang telah kami kirimkan.\n\nTerima kasih telah berbelanja di Rumah Fashion.";
            break;
        case 'diproses':
            $pesan = "Halo $nama_pelanggan,\n\nPesanan Anda dengan ID #$id_pembelian saat ini berstatus Sedang Diproses.\n\nTim kami sedang mempersiapkan pesanan Anda. Kami akan mengirimkan nomor resi pengiriman segera setelah pesanan dikirim.\n\nTerima kasih telah berbelanja di Rumah Fashion.";
            break;
        case 'dikirim':
            $pesan = "Halo $nama_pelanggan,\n\nPesanan Anda dengan ID #$id_pembelian saat ini berstatus Dikirim.\n\nPesanan Anda sedang dalam perjalanan. Anda akan menerima nomor resi pengiriman dalam email terpisah.\n\nTerima kasih telah berbelanja di Rumah Fashion.";
            break;
        case 'selesai':
            $pesan = "Halo $nama_pelanggan,\n\nPesanan Anda dengan ID #$id_pembelian saat ini berstatus Selesai.\n\nPesanan Anda telah diterima. Kami harap Anda puas dengan produk yang Anda beli.\n\nTerima kasih telah berbelanja di Rumah Fashion. Kami menantikan kunjungan Anda kembali!";
            break;
        default:
            $pesan = "Halo $nama_pelanggan,\n\nStatus pesanan Anda dengan ID #$id_pembelian telah diperbarui menjadi: $status.\n\nTerima kasih telah berbelanja di Rumah Fashion.";
    }
    
    return kirimEmailNotifikasi($email_pelanggan, $nama_pelanggan, $subjek, $pesan);
}

// Fungsi untuk mengirim notifikasi konfirmasi pesanan
function kirimNotifikasiKonfirmasiPesanan($id_pembelian, $email_pelanggan, $nama_pelanggan, $total_pembelian) {
    $subjek = EMAIL_SUBJECT_ORDER . $id_pembelian;
    $pesan = "Halo $nama_pelanggan,\n\nTerima kasih atas pesanan Anda di Rumah Fashion.\n\nID Pesanan: #$id_pembelian\nTotal Pembayaran: Rp " . number_format($total_pembelian) . "\n\nPesanan Anda saat ini berstatus Menunggu Pembayaran.\n\nSilakan lakukan pembayaran sesuai instruksi yang telah kami kirimkan.\n\nTerima kasih telah berbelanja di Rumah Fashion.";
    
    return kirimEmailNotifikasi($email_pelanggan, $nama_pelanggan, $subjek, $pesan);
}
?>