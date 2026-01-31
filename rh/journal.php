<?php
session_start();
require_once "../config/login.php";
if ($_SESSION["role"] !== "RH") exit("Accès refusé");

// Cette page est prête à intégrer un journal des actions futur
echo "<h2>Journal d'activité</h2><p>Fonctionnalité à développer.</p>";
