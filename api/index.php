<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once "db.php";

// Parse request method and URL path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path up to /api/
$pos = strpos($path, '/api/');
$route = $pos !== false ? trim(substr($path, $pos + 5), '/') : '';
$parts = explode('/', $route);

$resource = $parts[0] ?? '';
$id = isset($parts[1]) && is_numeric($parts[1]) ? (int)$parts[1] : null;

// Read JSON request body
$input = json_decode(file_get_contents("php://input"), true);

// ---------- STUDENTS ----------
if ($resource === 'students') {
    if ($method === 'GET' && $id === null) {
        // GET /api/students
        $result = $conn->query("SELECT studentId, name, department, semester FROM students");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));

    } elseif ($method === 'GET' && $id !== null) {
        // GET /api/students/101
        $stmt = $conn->prepare("SELECT studentId, name, department, semester FROM students WHERE studentId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row) {
            echo json_encode($row);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Student not found"]);
        }

    } elseif ($method === 'POST') {
        // POST /api/students
        $name = $input['name'] ?? '';
        $department = $input['department'] ?? '';
        $semester = (int)($input['semester'] ?? 1);

        $stmt = $conn->prepare("INSERT INTO students (name, department, semester) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $department, $semester);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode([
                "message" => "Student registered successfully",
                "studentId" => $stmt->insert_id,
                "status" => "success"
            ]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Failed to register student", "status" => "error"]);
        }

    } elseif ($method === 'PUT' && $id !== null) {
        // PUT /api/students/101
        $name = $input['name'] ?? '';
        $semester = (int)($input['semester'] ?? 1);

        $stmt = $conn->prepare("UPDATE students SET name = ?, semester = ? WHERE studentId = ?");
        $stmt->bind_param("sii", $name, $semester, $id);
        $stmt->execute();

        echo json_encode(["message" => "Student details updated successfully"]);

    } elseif ($method === 'DELETE' && $id !== null) {
        // DELETE /api/students/101
        $stmt = $conn->prepare("DELETE FROM students WHERE studentId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo json_encode(["message" => "Student record deleted successfully"]);
    } else {
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
    }

// ---------- COURSES ----------
} elseif ($resource === 'courses' && $method === 'GET') {
    $result = $conn->query("SELECT courseId, courseName, department FROM courses");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));

// ---------- ATTENDANCE ----------
} elseif ($resource === 'attendance' && $method === 'GET' && $id !== null) {
    $stmt = $conn->prepare("SELECT attendanceId, studentId, course, date, status FROM attendance WHERE studentId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));

// ---------- NOTICES ----------
} elseif ($resource === 'notices' && $method === 'GET') {
    $result = $conn->query("SELECT noticeId, title, date FROM notices");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));

} else {
    http_response_code(404);
    echo json_encode(["message" => "Endpoint not found"]);
}

$conn->close();
?>