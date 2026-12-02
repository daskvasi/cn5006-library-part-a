<?php

// αρχικοποίηση μεταβλητών βάσης δεδομένων αρχικοποίηση μεταβλητών βάσης δεδομένων 
$host     = "localhost";
$dbname   = "library_system";
$username = "root";
$password = "";

try {
    // Δημιουργία σύνδεσης με τη βάση δεδομένων μέσω PDO
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            // Εμφάνιση error σε περίπτωση σφάλματος της βάσης δεδομένων
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Επιστροφή των αποτελεσμάτων ως arrays
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Τερματισμός και εμφάνιση μηνύματος σε περίπτωση αποτυχίας σύνδεσης
    die("Database connection failed: " . $e->getMessage());
}
