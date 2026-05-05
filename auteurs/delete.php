<?php
require_once __DIR__ . '/../models/Auteur.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $auteur = new Auteur();
    if ($auteur->delete($id)) {
        header('Location: index.php?success=deleted');
        exit;
    }
}

header('Location: index.php?error=delete');
exit;
