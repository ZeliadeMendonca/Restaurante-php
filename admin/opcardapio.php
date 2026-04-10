<?php

require 'config.php';

if (!empty($_POST['txt_cardapio'])) {

    $cardapio = $_POST['txt_cardapio'];
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(" ", "", $foto);

    $foto_temp = $_FILES['file_foto']['tmp_name'];
    $destino = "img/" . $foto;
   
    
    
}



//echo"Cardapio".$cardapio."<br> Foto" .$foto;

    //CADASTRAR
    if(isset($_GET['acao']) && $_GET['acao']=='cadastrar'){
         if(move_uploaded_file($foto_temp, $destino)); {
        $insert = $db->prepare("INSERT INTO cardapio (cardapio, foto) VALUES (?, ?)");

        $insert->bindValue(1, $cardapio);
        $insert->bindValue(2, $foto);
        $insert->execute();

        header("Location: pgcardapio.php");
    }
    }

// EXCLUIR


if(isset($_GET['acao']) && $_GET['acao']=='editar'){
    //echo "cardapio excluido ID: ".$_GET['id']. "<br> foto: ".$_GET['foto'];

    $id = $_GET['id'];
    $fotodb = $_GET['foto'];

    if($_FILES['file_foto']['size']==0){
        echo 'sem foto';
        $edit = $db->prepare("UPDATE cardapio SET cardapio = ? WHERE idcardapio = ?");
        $edit->bindValue(1, $cardapio);
         $edit->bindValue(2, $id);
         $edit->execute();


    }else{
        echo 'Com foto';
        unlink('img/'.$fotodb);


         
         if(move_uploaded_file($foto_temp, $destino)); {
      $edit = $db->prepare("UPDATE cardapio SET cardapio = ?, foto = ? WHERE idcardapio = ?");
        
        $insert->bindValue(1, $cardapio);
        $insert->bindValue(2, $foto);
         $insert->bindValue(3, $id);
        $insert->execute();

        header("Location: pgcardapio.php");
    }
    }

//     $del = $db->prepare("DELETE FROM cardapio WHERE idcardapio = ?");
//     $del->bindValue(1, $id);
//     $del->execute();

//     unlink('img/'.$foto);

//     header("Location: pgcardapio.php");
 }
?>