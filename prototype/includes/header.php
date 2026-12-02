<?php
/**
 * Κοινό header όλων των σελίδων.
 */
// Φόρτωση της κλάσης Auth και αρχικοποίηση της συνεδρίας
require_once __DIR__ . '/auth.php';
Auth::start();

// Ορισμός προεπιλεγμένων τιμών για τον τίτλο και τις ρυθμίσεις της κεφαλίδας
$pageTitle = $pageTitle ?? 'Mitropolitiko Project Library';
$extraHead = $extraHead ?? '';
$homePage  = $homePage ?? false;
// Έλεγχος αν υπάρχει συνδεδεμένος χρήστης
$isLogged  = Auth::check();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Mitropolitiko Project Library</title>
    <link rel="stylesheet" href="css/style.css">
    <?php echo $extraHead; ?>
</head>
<body>

<!-- Κοινή κεφαλίδα και μενού πλοήγησης της εφαρμογής -->
<header class="site-header">
    <h2><a href="index.php">Mitropolitiko Project Library</a></h2>

    <nav>
        <a href="index.php">Αρχική</a>

        <?php if ($homePage): ?>
            <!-- Σύνδεσμοι μετάβασης στις ενότητες της αρχικής σελίδας -->
            <a href="#about">Σχετικά</a>
            <a href="#location">Τοποθεσία</a>
        <?php endif; ?>

        <?php if ($isLogged): ?>
            <!-- Επιλογές πλοήγησης-->
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout (<?php echo e(Auth::username()); ?>)</a>
        <?php else: ?>
            <!-- Επιλογές πλοήγησης για επισκέπτες -->
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Κύριο μέρος περιεχομένου της σελίδας -->
<main<?php echo $homePage ? '' : ' class="container"'; ?>>
