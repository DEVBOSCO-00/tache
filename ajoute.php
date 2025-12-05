<?php
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=gestion_taches","root","");
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $desc=$_POST['desc'];
        if (isset($desc) && !empty($desc)) {
            $Stmt=$pdo->query("INSERT INTO taches (description) VALUES ('$desc')");
            header("Location:to_do_list.php");
        }
    } catch (PDOException $e) {
        echo "Erreur :".$e->getMessage();
    }
?>