<?php
require_once __DIR__ . '/../models/Categorie.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $categorie = new Categorie();
    if ($categorie->delete($id)) {
        header('Location: index.php?success=deleted');
        exit;
    }
}

header('Location: index.php?error=delete');
exit;
