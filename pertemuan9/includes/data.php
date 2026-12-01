<?php
// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan: admin / rahasia123 dan ayu / pembeli123
$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$3UEphsaJssIy7ukPL0G47eF5QdUqkX/u0KcBOTfjZB9qbl2435SZ2',
    ],
    "ayu" => [
        "nama"     => "Putu Ayu",
        "password" => '$2y$10$bOdYxudqSySIIhY7AnrYyuLMkrTxpE6jEybgmTAHSJr48ajdv1WxS',
    ],
];

$namaToko = "Toko Latihan";

$produk = [
    "P01" => [
        "nama"   => "Keyboard Mekanikal",
        "harga"  => 350000,
        "diskon" => 10,
        "stok"   => 5,
        "ikon"   => "⌨️",
    ],
    "P02" => [
        "nama"   => "Mouse Wireless",
        "harga"  => 150000,
        "diskon" => 0,
        "stok"   => 8,
        "ikon"   => "🖱️",
    ],
    "P03" => [
        "nama"   => "Headset Gaming",
        "harga"  => 250000,
        "diskon" => 20,
        "stok"   => 0,
        "ikon"   => "🎧",
    ],
];