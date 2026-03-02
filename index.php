<?php include("connexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des Marchés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">Liste des Marchés du Bénin</h2>
    <div class="row">

<?php
$sql = "SELECT * FROM Marche";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
?>

<div class="col-md-4 mb-4">
    <div class="card">
        <img src="<?php echo $row['image']; ?>" class="card-img-top" height="200">
        <div class="card-body">
            <h5 class="card-title"><?php echo $row['nomMarche']; ?></h5>
            <p class="card-text">Capacité : <?php echo $row['capacite']; ?> places</p>
        </div>
    </div>
</div>

<?php } ?>

    </div>
</div>

</body>
</html>