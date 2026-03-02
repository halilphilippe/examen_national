<?php include("connexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Marché</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Ajouter un nouveau marché</h2>

<form action="" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nom du marché</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Capacité</label>
        <input type="number" name="capacite" class="form-control">
    </div>

    <div class="mb-3">
        <label>Adresse</label>
        <input type="text" name="adresse" class="form-control">
    </div>

    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="telephone" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" name="ajouter" class="btn btn-primary">
        Enregistrer
    </button>

</form>
</div>