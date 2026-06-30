<?php
/**
 * StageLink v3 - Application / Redirection Étudiant
 * CORRECTION PATHS : Chemin rendu relatif pour éviter l'erreur 404 f XAMPP
 */
require_once __DIR__ . '/../includes/session.php';
requireRole('student');

// Puisque le fichier est déjà dans le dossier 'student', on redirige directement
header('Location: internships.php');
exit;
