
<form action="store.php" method="POST">

    <label for="intitule">Intitulé</label>
    <input type="text" id="intitule" name="intitule">

    <label for="description">Description</label>
    <textarea id="description" name="description"></textarea>

    <label for="categorie">Catégorie</label>
    <input type="text" id="categorie" name="categorie">

    <label for="formateur">Formateur</label>
    <input type="text" id="formateur" name="formateur">

    <label for="niveau">Niveau</label>
    <select name="niveau" id="niveau">
        <option value="Debutant">Débutant</option>
        <option value="Intermediaire">Intermédiaire</option>
        <option value="Avance">Avancé</option>
    </select>

    <button type="submit">Ajouter</button>

</form>

<?php

$intitule = $_POST['intitule'];

$description = $_POST['description'];

$categorie = $_POST['categorie'];

$formateur = $_POST['formateur'];

$niveau = $_POST['niveau'];

?>