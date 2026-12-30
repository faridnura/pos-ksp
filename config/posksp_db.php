<?php

// Struktur tabel: nama kolom => [label, jenis]
return [
    'barang-kategori-barang' => ['judul' => 'Kategori & Jenis Barang', 'tabel' => [
        'ksp_kategori' => ['judul' => 'Kategori Barang', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'varian_utama' => ['Varian Utama Produk', 'teks']]],
    ]],
    'barang-barang' => ['judul' => 'Jenis Barang', 'tabel' => [
        'ksp_barang' => ['judul' => 'Data Jenis Barang', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'kategori' => ['Kategori', 'teks'], 'hpp' => ['HPP', 'angka'], 'margin' => ['Margin', 'angka'], 'satuan' => ['Satuan', 'teks'], 'bentuk_kirim' => ['Bentuk Kirim', 'teks'], 'isi' => ['Isi', 'teks'], 'status' => ['Status', 'teks'], 'varian' => ['Varian', 'teks'], 'stok_minimum' => ['Stok Minimum', 'angka']]],
    ]],
    'barang-saldo-awal-barang' => ['judul' => 'Saldo Awal Barang', 'tabel' => [
        'ksp_saldo_awal' => ['judul' => 'Data Saldo Awal Barang', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama Produk', 'teks'], 'qty' => ['Qty', 'angka'], 'hpp' => ['HPP', 'angka']]],
    ]],
    'barang-stok-barang' => ['judul' => 'Stok Barang', 'tabel' => [
        'ksp_stok' => ['judul' => 'Data Stok Barang', 'kolom' => ['warehouse' => ['Warehouse', 'teks'], 'kode' => ['Kode', 'teks'], 'nama' => ['Nama Produk', 'teks'], 'stok' => ['Stok', 'angka']]],
    ]],
    'customer-area-customer' => ['judul' => 'Area Customer', 'tabel' => [
        'ksp_area' => ['judul' => 'Data Area Customer', 'kolom' => ['nama' => ['Nama Area', 'teks']]],
    ]],
    'customer-grup-customer' => ['judul' => 'Grup Customer', 'tabel' => [
        'ksp_grup' => ['judul' => 'Data Grup Customer', 'kolom' => ['nama' => ['Nama Grup', 'teks']]],
    ]],
    'customer-data-customer' => ['judul' => 'Data Customer', 'tabel' => [
        'ksp_customer' => ['judul' => 'Data Customer', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'alamat' => ['Alamat', 'teks'], 'area' => ['Area', 'teks'], 'grup' => ['Grup', 'teks'], 'varian' => ['Varian Produk', 'teks'], 'tabungan' => ['Sld. Awal Tabungan', 'angka'], 'jatuh_tempo' => ['Jatuh Tempo', 'teks'], 'status' => ['Status', 'teks']]],
    ]],
    'customer-saldo-piutang' => ['judul' => 'Saldo Piutang Customer', 'tabel' => [
        'ksp_piutang' => ['judul' => 'Data Saldo Piutang', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama Customer', 'teks'], 'lancar' => ['Piutang Lancar', 'angka'], 'macet' => ['Piutang Macet', 'angka'], 'pinjaman' => ['Piutang Pinjaman', 'angka']]],
    ]],
    'customer-limit-piutang' => ['judul' => 'Limit Piutang Customer', 'tabel' => [
        'ksp_limit' => ['judul' => 'Data Limit Piutang Customer', 'kolom' => ['tanggal' => ['Tanggal', 'tanggal'], 'limit_piutang' => ['Limit Piutang', 'angka'], 'limit_faktur' => ['Limit Faktur', 'angka'], 'limit_top' => ['Limit TOP', 'angka'], 'ket' => ['Ket', 'teks']]],
        'ksp_limit_tambahan' => ['judul' => 'Data Tambahan Limit Piutang Customer', 'kolom' => ['tanggal' => ['Tanggal', 'tanggal'], 'limit_piutang' => ['Limit Piutang', 'angka'], 'limit_faktur' => ['Limit Faktur', 'angka'], 'limit_top' => ['Limit TOP', 'angka'], 'ket' => ['Ket', 'teks']]],
    ]],
    'supplier-data-supplier' => ['judul' => 'Data Suplier', 'tabel' => [
        'ksp_supplier' => ['judul' => 'Data Suplier', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'alamat' => ['Alamat', 'teks'], 'telp' => ['Telp.', 'teks']]],
    ]],
    'supplier-saldo-hutang' => ['judul' => 'Saldo Hutang Suplier', 'tabel' => [
        'ksp_hutang' => ['judul' => 'Data Saldo Hutang Suplier', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama Suplier', 'teks'], 'jumlah' => ['Jumlah Hutang', 'angka']]],
    ]],
    'warehouse' => ['judul' => 'Warehouse', 'tabel' => [
        'ksp_warehouse' => ['judul' => 'Data Warehouse', 'kolom' => ['kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks']]],
    ]],
    'mapping-coa' => ['judul' => 'Mapping COA', 'tabel' => [
        'ksp_coa' => ['judul' => 'Mapping COA', 'kolom' => ['produk' => ['Produk', 'teks'], 'area' => ['Area', 'teks'], 'kas' => ['Kas', 'teks'], 'persediaan' => ['Persediaan', 'teks'], 'utang' => ['Utang', 'teks'], 'piutang' => ['Piutang', 'teks'], 'pendapatan' => ['Pendapatan', 'teks'], 'hpp' => ['HPP', 'teks'], 'retur' => ['Retur', 'teks'], 'kerugian' => ['Kerugian', 'teks'], 'tabungan' => ['Tabungan', 'teks'], 'piutang_sales' => ['Piutang Sales', 'teks']]],
    ]],
];
