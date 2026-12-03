<?php

$nom = $_POST["nom"] ?? "";
$permis = $_POST["permis"] ?? "";
$residence = $_POST["residence"] ?? "";
$voiture = $_POST["voiture"] ?? "";
$duree = $_POST["duree"] ?? "";

if ($nom == "" || $permis == "" || $residence == "" || $voiture == "" || $duree == "") {
  echo "Merci de remplir tous les champs";
} else {
  echo "Merci " . $nom . ", votre reservation pour la " . $voiture . " (" . $duree . " jours) est validee. Vous serez contacte des que la voiture sera disponible.";
}