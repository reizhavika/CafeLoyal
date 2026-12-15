<?php

$id=$_GET['id'];
if(!empty($id)){

    $db->del("hadiah",['id_hadiah'=>$id]);
    echo "<script>window.location.assign('./?page=data-hadiah');</script>";

}