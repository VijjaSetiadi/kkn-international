<?php
$target = '/home/u162161072/domains/kkn.internationalusm.com/public_html/storage/app/public';
$link = '/home/u162161072/domains/kkn.internationalusm.com/public_html/public/storage';

// Hapus link lama jika ada
if (file_exists($link)) {
    unlink($link);
}

// Buat symbolic link
if (symlink($target, $link)) {
    echo "✅ Symbolic link berhasil dibuat!<br>";
    echo "Target: $target<br>";
    echo "Link: $link";
} else {
    echo "❌ Gagal membuat symbolic link.<br>";
    echo "Pastikan folder storage/app/public sudah ada.";
}
?>