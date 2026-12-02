<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metode request harus POST!';
    exit;
}

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

if ($nama === '') {
    echo 'Input nama tidak boleh kosong!';
    exit;
}

echo "Halo, {$nama}! Selamat datang di AJAX!";
