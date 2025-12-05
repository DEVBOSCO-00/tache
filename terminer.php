<?php
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=gestion_taches","root","");
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $id=$_GET['ID'];
        if (isset($id) && !empty($id)) {
            $stmt=$pdo->exec("UPDATE taches SET est_terminee = 1  WHERE ID = '$id'");
            header("Location:to_do_list.php");
        }
    } catch (PDOException $e) {
        echo "Erreur :".$e->getMessage();
    }
?>