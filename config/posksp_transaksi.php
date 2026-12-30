<?php

// url => [judul, ikon, label pihak, label keterangan]
return [
    'penjualan-surat-jalan' => ['Surat Jalan', '🚚', 'Customer', 'Barang dikirim'],
    'penjualan-retur-penjualan' => ['Retur Penjualan', '↩️', 'Customer', 'Barang diretur'],
    'persediaan-purchase-orders' => ['Purchase Orders', '📝', 'Suplier', 'Barang dipesan'],
    'persediaan-penerimaan-barang' => ['Penerimaan Barang', '📥', 'Suplier', 'Barang diterima'],
    'persediaan-retur-pembelian' => ['Retur Pembelian', '📤', 'Suplier', 'Barang diretur'],
    'persediaan-mutasi-barang' => ['Mutasi Barang', '🔁', 'Gudang asal dan tujuan', 'Barang dipindah'],
    'persediaan-mutasi-stok-jenis' => ['Mutasi Stok Jenis', '🔀', 'Gudang', 'Jenis asal dan tujuan'],
    'persediaan-stok-opname' => ['Stok Opname', '🔍', 'Gudang', 'Barang dan hasil hitung'],
    'persediaan-koreksi-stok' => ['Koreksi Stok', '🛠️', 'Gudang', 'Barang dan alasan'],
    'kasir-pembayaran-piut-cust' => ['Pembayaran Piutang Customer', '💵', 'Customer', 'Cara bayar'],
    'kasir-pembayaran-hut-supp' => ['Pembayaran Hutang Suplier', '🏦', 'Suplier', 'Cara bayar'],
    'back-office-kontrabon-piutang' => ['Kontrabon Piutang', '📑', 'Customer', 'Faktur yang ditagih'],
    'back-office-mutasi-piutang' => ['Mutasi Piutang', '🔄', 'Customer', 'Asal, tujuan, dan alasan'],
    'back-office-adjustment' => ['Adjustment', '⚖️', 'Pihak terkait', 'Alasan penyesuaian'],
    'back-office-transaksi-dibatalkan' => ['Transaksi Dibatalkan', '🚫', 'Pihak terkait', 'Nomor dan alasan batal'],
];
