<?php

header('Content-Type: application/json');

if(isset($_POST['pesan'])){

    $pesan = strtolower(trim($_POST['pesan']));

    if($pesan == "siapa aku"){
        $reply = "Kamu adalah Falah Asbi Pangestu, NIM 2311102045, kelas IF 11 04";
    }
    elseif($pesan == "halo"){
        $reply = "Halo juga!";
    }
    else{
        $reply = "Server: " . $_POST['pesan'];
    }

    echo json_encode([
        "reply" => $reply
    ]);
}

?>