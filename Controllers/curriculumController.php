<?php
require_once '../include/dbconnect.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'addDepartment':
        addDepartment($conn);
        break;
    case 'getDepartments':
        getDepartments($conn);
        break;
    case 'deleteDepartment':
        deleteDepartment($conn);
        break;
    case 'addSemester':
        addSemester($conn);
        break;
    case 'getSemesters':
        getSemesters($conn);
        break;
    case 'deleteSemester':
        deleteSemester($conn);
        break;
    case 'addCourse':
        addCourse($conn);
        break;
    case 'getCourses':
        getCourses($conn);
        break;
    case 'deleteCourse':
        deleteCourse($conn);
        break;
    case 'updateCourse':
        updateCourse($conn);
        break;
    case 'getCourse':
        getCourse($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function addDepartment($conn) {
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name) || empty($code)) {
        echo json_encode(['success' => false, 'message' => 'Name and code are required']);
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO departments (name, code, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $code, $description);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Department added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add department']);
    }
    $stmt->close();
}

function getDepartments($conn) {
    $result = $conn->query("SELECT * FROM departments ORDER BY name");
    $departments = [];
    
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    
    echo json_encode(['success' => true, 'departments' => $departments]);
}

function deleteDepartment($conn) {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Department deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete department']);
    }
    $stmt->close();
}

function addSemester($conn) {
    $department_id = $_POST['department_id'] ?? 0;
    $name = trim($_POST['name'] ?? '');
    $semester_number = $_POST['semester_number'] ?? 0;
    
    if (empty($department_id) || empty($name) || empty($semester_number)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO semesters (department_id, name, semester_number) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $department_id, $name, $semester_number);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Semester added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add semester']);
    }
    $stmt->close();
}

function getSemesters($conn) {
    $query = "SELECT s.*, d.name as department_name 
              FROM semesters s 
              JOIN departments d ON s.department_id = d.id 
              ORDER BY d.name, s.semester_number";
    $result = $conn->query($query);
    $semesters = [];
    
    while ($row = $result->fetch_assoc()) {
        $semesters[] = $row;
    }
    
    echo json_encode(['success' => true, 'semesters' => $semesters]);
}

function deleteSemester($conn) {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $conn->prepare("DELETE FROM semesters WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Semester deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete semester']);
    }
    $stmt->close();
}

function addCourse($conn) {
    $semester_id = $_POST['semester_id'] ?? 0;
    $course_name = trim($_POST['course_name'] ?? '');
    $course_code = trim($_POST['course_code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration_weeks = $_POST['duration_weeks'] ?? 0;
    $status = $_POST['status'] ?? 'upcoming';
    $color = $_POST['color'] ?? '#122c7c';
    
    if (empty($semester_id) || empty($course_name) || empty($course_code) || empty($duration_weeks)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO courses (semester_id, course_name, course_code, description, duration_weeks, status, color) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $semester_id, $course_name, $course_code, $description, $duration_weeks, $status, $color);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Course added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add course']);
    }
    $stmt->close();
}

function getCourses($conn) {
    $query = "SELECT c.*, s.name as semester_name, d.name as department_name 
              FROM courses c 
              JOIN semesters s ON c.semester_id = s.id 
              JOIN departments d ON s.department_id = d.id 
              ORDER BY d.name, s.semester_number";
    $result = $conn->query($query);
    $courses = [];
    
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    
    echo json_encode(['success' => true, 'courses' => $courses]);
}

function deleteCourse($conn) {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Course deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete course']);
    }
    $stmt->close();
}

function updateCourse($conn) {
    $id = $_POST['id'] ?? 0;
    $semester_id = $_POST['semester_id'] ?? 0;
    $course_name = trim($_POST['course_name'] ?? '');
    $course_code = trim($_POST['course_code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration_weeks = $_POST['duration_weeks'] ?? 0;
    $status = $_POST['status'] ?? 'upcoming';
    $color = $_POST['color'] ?? '#122c7c';
    
    if (empty($id) || empty($semester_id) || empty($course_name) || empty($course_code) || empty($duration_weeks)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        return;
    }
    
    $stmt = $conn->prepare("UPDATE courses SET semester_id = ?, course_name = ?, course_code = ?, description = ?, duration_weeks = ?, status = ?, color = ? WHERE id = ?");
    $stmt->bind_param("issssssi", $semester_id, $course_name, $course_code, $description, $duration_weeks, $status, $color, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Course updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update course']);
    }
    $stmt->close();
}

function getCourse($conn) {
    $id = $_GET['id'] ?? 0;
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Course ID is required']);
        return;
    }
    
    $query = "SELECT c.*, s.name as semester_name, s.semester_number, d.name as department_name 
              FROM courses c 
              JOIN semesters s ON c.semester_id = s.id 
              JOIN departments d ON s.department_id = d.id 
              WHERE c.id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        return;
    }
    
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'course' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
    }
    $stmt->close();
}

$conn->close();
?>
