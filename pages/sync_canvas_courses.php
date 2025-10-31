<?php
include("config.php"); // connexion à la base via PDO
include("canvas_config.php"); // accès API Canvas

list($response, $code) = canvas_api_get("api/v1/courses");

if ($code != 200) {
    die("Erreur API Canvas : $response");
}

$courses = json_decode($response, true);

foreach ($courses as $course) {
    $canvas_id = $course['id'];
    $name = $course['name'];
    $description = $course['description'] ?? '';
    $category_id = 1; // Par défaut : "débutant"

    // Vérifie si le cours existe déjà
    $stmt = $pdo->prepare("SELECT * FROM course WHERE CourseID = ?");
    $stmt->execute([$canvas_id]);

    if ($stmt->rowCount() === 0) {
        // Insérer dans la base
        $insert = $pdo->prepare("INSERT INTO course (CourseID, CourseName, Description, CategoryID)
                                 VALUES (?, ?, ?, ?)");
        $insert->execute([$canvas_id, $name, $description, $category_id]);

        echo " Cours ajouté : $name <br>";
    } else {
        echo " Cours déjà en base : $name <br>";
    }
}
