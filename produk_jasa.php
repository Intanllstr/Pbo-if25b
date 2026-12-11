<?php
 
 require_once('./Jasa.php');
 require_once('./VirtualAccount.php');
 require_once('./Qris.php');


 use Pbo\MarketPlace\Jasa;
 use Pbo\MarketPlace\VirtualAccount;
 use Pbo\MarketPlace\Qris;

 //object
$produk = new Jasa();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga('10000000')
       ->setStok(5);


//hitung harga
//$pajak = Produk::PAJAK * 100;
//$jumlahPajak = $produk->harga * Produk::PAJAK;

//total
//$total = $produk->harga + $jumlahPajak;

//hasil
echo "Produk: " . $produk->getNama();
echo "<br/>";

echo "Harga: " . $produk->getHarga();
echo "<br/>";

echo "Stok: " . $produk->getStok();
echo "<br/>";

echo "Pajak: " . $produk->pajak() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp. " . $produk->total();
echo "<br/>";

echo "Metode pembayaran: " . $produk->payment(new VirtualAccount());
echo "<br/>";

echo "Metode pembayaran: " . $produk->payment(new Qris());
