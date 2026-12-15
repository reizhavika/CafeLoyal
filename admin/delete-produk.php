<?php

$id=$_GET['id'];
if(!empty($id)){

$d=$db->get("produk",['id_produk'=>$id]);

if($d && !empty($d['gambar'])){
  unlink("../assets/img2/$d[gambar]");
}

$db->del("produk",['id_produk'=>$id]);

echo "<script>window.location.assign('./?page=produk');</script>";
}
?>