<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'velvee';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

function sanitizeInput($data)
{
    return htmlspecialchars(strip_tags($data));
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method === "POST" && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo->query("SELECT * FROM users");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($users);
        } catch (PDOException $e) {
            echo json_encode(['error' => 'Failed to fetch users: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        if (!empty($name) && !empty($email)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES(?, ?)");
                if ($stmt->execute([$name, $email])) {
                    echo json_encode(['message' => 'User added successfully']);
                } else {
                    echo json_encode(['error' => 'Failed to add user']);
                }
            } catch (PDOException $e) {
                echo json_encode(['error' => 'Database error during insertion: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['error' => 'Invalid input, Name and Email required']);
        }
        break;

    case 'PUT':
        $id = sanitizeInput($_POST['id']);
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        if (!empty($id) && !empty($name) && !empty($email)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                if ($stmt->execute([$name, $email, $id])) {
                    echo json_encode(['message' => 'User updated successfully']);
                } else {
                    echo json_encode(['error' => 'Failed to updated user']);
                }
            } catch (PDOException $e) {
                echo json_encode(['error' => 'Database error during update: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['error' => 'Invalid Input. ID, name and email are required']);
        }
        break;

    case 'DELETE':
        $id = sanitizeInput($_POST['id']);
        if (!empty($id)) {
            try {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                if ($stmt->execute([$id])) {
                    echo json_encode(['message' => 'User Deleted successfully']);
                } else {
                    echo json_encode(['error' => 'Failed to delete user']);
                }
            } catch (PDOException $e) {
                echo json_encode(['error' => 'Database error during deletion: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['error' => 'Invalid Input. user id is required']);
        }
        break;

    default:
        echo json_encode(['error' => 'Invalid required method']);
        break;
}
