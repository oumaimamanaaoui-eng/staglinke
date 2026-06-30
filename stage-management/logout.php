<?php
/**
 * StageLink v3 - Déconnexion COMPLÈTE
 *
 * CORRECTION BUG SESSION PERSISTANTE & PATHS :
 * Ce script détruit totalement la session et redirige vers le bon chemin.
 */

// Démarrer la session pour pouvoir la détruire
require_once __DIR__ . '/includes/session.php';

// ── Étape 1 + 2 + 3 : destruction complète via destroySession() ──
destroySession();

// ── Rediriger vers login avec message de confirmation ──
// On recrée une session temporaire juste pour le flash
session_start();
setFlash('success', 'Vous avez été déconnecté avec succès.');

header('Location: login.php'); // CORRECTION : relative path (bla slash)
exit;
