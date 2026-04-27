<?php
require_once 'config.php';

/**
 * MySQLi OOP Authentication
 */
function authenticateMySQLiOOP($username, $password) {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($mysqli->connect_error) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $mysqli->close();
            return [
                'success' => true, 
                'user_id' => $user['id'],
                'username' => $user['username']
            ];
        }
    }
    
    $stmt->close();
    $mysqli->close();
    return ['success' => false, 'message' => 'Invalid credentials'];
}

/**
 * MySQLi Procedural Authentication
 */
function authenticateMySQLiProc($username, $password) {
    $mysqli = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$mysqli) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    $stmt = mysqli_prepare($mysqli, "SELECT id, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            mysqli_stmt_close($stmt);
            mysqli_close($mysqli);
            return [
                'success' => true, 
                'user_id' => $user['id'],
                'username' => $user['username']
            ];
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($mysqli);
    return ['success' => false, 'message' => 'Invalid credentials'];
}

/**
 * PDO Authentication
 */
function authenticatePDO($username, $password) {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($user = $stmt->fetch()) {
            if (password_verify($password, $user['password'])) {
                return [
                    'success' => true, 
                    'user_id' => $user['id'],
                    'username' => $user['username']
                ];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid credentials'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
}
?> 