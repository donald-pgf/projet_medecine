<?php
session_start();

if (!isset($_SESSION['nom']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "medecine");

if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM utilisateurs WHERE id=? AND role='client'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: patients.php");
exit();
?>