<?php
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_taches","root","");
    $taches = $pdo->query("SELECT * FROM taches")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO_DO_LIST</title>
    <link href="bootcss.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> 
    <link rel="stylesheet" href="booticon.css"> 
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="tache">
        <form action="ajoute.php" method="POST">
            <input type="text" required name="desc" placeholder="nouvelle tache" class="zone">
            <input type="submit" value="Ajouter" class="but">
        </form>
        <ol>
            <?php
                foreach($taches as $tache): 
            ?>
            <li style="text-decoration: <?=$tache['est_terminee']?'line-through':'none'?>"><?=htmlspecialchars($tache['description'])?>
                <a href="terminer.php?ID=<?=$tache['ID']?>"><i class="bi bi-check2-circle"></i></a>
                <a href="supprimer.php?ID=<?=$tache['ID']?>"><i class="bi bi-x-circle"></i></a>
            </li>
            <?php endforeach;?>
        </ol>
    </section>
</body>
</html>