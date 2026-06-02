<?php
// Configuration de la connexion à la base de données
$host = 'localhost'; // Remplace par ton hôte
$user = 'ThePrince'; // Remplace par ton utilisateur
$password = '@m2admin'; // Remplace par ton mot de passe
$db = 'Guypson'; // Remplace par le nom de ta base de données

// Connexion à la base de données
$conn = new mysqli($host, $user, $password, $db);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Déterminer le type de la variable
function determineType($value) {
    if (is_int($value)) {
        return 'i';
    } elseif (is_float($value)) {
        return 'd';
    } elseif (is_string($value)) {
        return 's';
    } else {
        return 'b'; // b pour blob, ou pour tout ce qui ne rentre pas dans les autres catégories
    }
}

// Fonction pour exécuter une requête préparée
function executePreparedQuery($query, $types, ...$params) {
    global $conn;
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        logError("Erreur de préparation : " . $conn->error);
        return "Erreur de préparation : " . $conn->error;
    }
    
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    
    if ($stmt->execute()) {
        return $stmt->affected_rows > 0 ? "Success" : "No changes made";
    } else {
        logError("Erreur d'exécution : " . $stmt->error);
        return "Erreur d'exécution : " . $stmt->error;
    }
}

// Fonction pour insérer des données
function insert($table, $data) {
    // Validation des données
    foreach ($data as $key => $value) {
        if ($key === 'GPS' && !preg_match('/^POINT\(\s*-?\d+\.\d+\s*-?\d+\.\d+\s*\)$/', $value)) {
            return "Erreur : format GPS invalide";
        }
    }

    $columns = implode(", ", array_keys($data));
    $placeholders = [];
    
    // Déterminer les types et préparer les valeurs
    $types = '';
    $values = [];
    foreach ($data as $key => $value) {
            $placeholders[] = '?';
            $types .= determineType($value);
            $values[] = $value;
        }
    
    // Créer la chaîne de placeholders en joignant les éléments du tableau
    $placeholders = implode(", ", $placeholders);
    
    $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    return executePreparedQuery($query, $types, ...$values);
}

// Fonction pour mettre à jour des données
function update($table, $data, $conditions, $params) {
    // Validation des données
    foreach ($data as $key => $value) {
        if ($key === 'GPS' && !preg_match('/^POINT\(\s*-?\d+\.\d+\s*-?\d+\.\d+\s*\)$/', $value)) {
            return "Erreur : format GPS invalide";
        }
    }

    $set = '';
    $types = '';
    $values = [];
    
    foreach ($data as $key => $value) {
            $set .= "$key=?, ";
            $types .= determineType($value);
            $values[] = $value;
        }
    
    $set = rtrim($set, ", "); // Supprimer la dernière virgule et l'espace
    
    // Ajouter les paramètres de condition à la fin des valeurs
    foreach ($params as $param) {
        $types .= determineType($param);
        $values[] = $param;
    }  
    
    $query = "UPDATE $table SET $set WHERE $conditions";
    
    return executePreparedQuery($query, $types, ...$values);
}

// Fonction pour supprimer des données
function deleteT($table, $conditions, $params) {
    // Validation des données
    foreach ($params as $param) {
        if (!is_scalar($param)) {
            return "Erreur : Paramètre de condition invalide";
        }
    }

    $types = '';
    foreach ($params as $param) {
        $types .= determineType($param);
    }
    
    $query = "DELETE FROM $table WHERE $conditions";
    return executePreparedQuery($query, $types, ...$params);
}

// Fonction pour lire des données
function select($table, $columns = "*", $conditions = "", $params = []) {
    // Validation des paramètres
    foreach ($params as $param) {
        if (!is_scalar($param)) {
            return "Erreur : Paramètre de condition invalide";
        }
    }

    $types = '';
    foreach ($params as $param) {
        $types .= determineType($param);
    }
    
    $query = "SELECT $columns FROM $table";
    if ($conditions) {
        $query .= " WHERE $conditions";
    }
    
    global $conn;
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        logError("Erreur de préparation : " . $conn->error);
        return "Erreur de préparation : " . $conn->error;
    }
    
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        logError("Erreur d'exécution : " . $stmt->error);
        return "Erreur d'exécution : " . $stmt->error;
    }
}

// Fonction pour enregistrer les erreurs dans un fichier log
function logError($message) {
    $logFile = 'error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}
