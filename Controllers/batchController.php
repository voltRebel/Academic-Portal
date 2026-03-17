<?php
require_once '../include/dbconnect.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'addBatch':
        addBatch($conn);
        break;
    case 'getBatches':
        getBatches($conn);
        break;
    case 'getBatchSchedule':
        getBatchSchedule($conn);
        break;
    case 'deleteBatch':
        deleteBatch($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function addBatch($conn) {
    $batch_name = trim($_POST['batch_name'] ?? '');
    $department_id = $_POST['department_id'] ?? 0;
    $semester_id = $_POST['semester_id'] ?? 0;
    $batch_type = $_POST['batch_type'] ?? 'weekdays';
    $start_time = $_POST['start_time'] ?? '';
    $duration_hours = $_POST['duration_hours'] ?? 0;
    $start_date = $_POST['start_date'] ?? '';
    $weekdays = $_POST['weekdays'] ?? '';
    
    if (empty($batch_name) || empty($department_id) || empty($semester_id) || empty($start_time) || empty($start_date)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        return;
    }
    
    // Ensure start date is a Monday
    $startDateTime = new DateTime($start_date);
    $dayOfWeek = $startDateTime->format('N'); // 1 = Monday, 7 = Sunday
    
    if ($dayOfWeek != 1) {
        echo json_encode(['success' => false, 'message' => 'Start date must be a Monday']);
        return;
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert batch
        $stmt = $conn->prepare("INSERT INTO batches (department_id, semester_id, batch_name, batch_type, start_time, duration_hours, start_date, weekdays) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssiss", $department_id, $semester_id, $batch_name, $batch_type, $start_time, $duration_hours, $start_date, $weekdays);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to create batch: " . $stmt->error);
        }
        
        $batch_id = $conn->insert_id;
        $stmt->close();
        
        // Get all courses for this semester
        $query = "SELECT id, duration_weeks FROM courses WHERE semester_id = ? ORDER BY id";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $semester_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $courses = [];
        
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
        $stmt->close();
        
        // Calculate schedule for each course (Monday-Friday only)
        $current_date = new DateTime($start_date);
        $sequence = 1;
        
        foreach ($courses as $course) {
            $duration_weeks = $course['duration_weeks'];
            $end_date = clone $current_date;
            
            // Add weeks but only count Monday-Friday
            $end_date->modify("+".($duration_weeks - 1)." weeks");
            // Set to Friday of that week
            $end_date->modify('Friday this week');
            
            $start_date_str = $current_date->format('Y-m-d');
            $end_date_str = $end_date->format('Y-m-d');
            
            $stmt = $conn->prepare("INSERT INTO batch_schedules (batch_id, course_id, start_date, end_date, sequence_order) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iissi", $batch_id, $course['id'], $start_date_str, $end_date_str, $sequence);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to create schedule: " . $stmt->error);
            }
            
            $stmt->close();
            
            // Move to next Monday
            $current_date = clone $end_date;
            $current_date->modify("+3 days"); // Friday + 3 days = Monday
            $sequence++;
        }
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Batch created successfully', 'batch_id' => $batch_id]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getBatches($conn) {
    $query = "SELECT b.*, d.name as department_name, s.name as semester_name 
              FROM batches b 
              JOIN departments d ON b.department_id = d.id 
              JOIN semesters s ON b.semester_id = s.id 
              ORDER BY b.start_date DESC";
    $result = $conn->query($query);
    $batches = [];
    
    while ($row = $result->fetch_assoc()) {
        $batches[] = $row;
    }
    
    echo json_encode(['success' => true, 'batches' => $batches]);
}

function getBatchSchedule($conn) {
    $batch_id = $_GET['batch_id'] ?? 0;
    
    if (empty($batch_id)) {
        echo json_encode(['success' => false, 'message' => 'Batch ID is required']);
        return;
    }
    
    $query = "SELECT bs.*, c.course_name, c.course_code, c.color, c.duration_weeks
              FROM batch_schedules bs
              JOIN courses c ON bs.course_id = c.id
              WHERE bs.batch_id = ?
              ORDER BY bs.sequence_order";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedules = [];
    
    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
    
    $stmt->close();
    echo json_encode(['success' => true, 'schedules' => $schedules]);
}

function deleteBatch($conn) {
    $batch_id = $_POST['batch_id'] ?? 0;
    
    if (empty($batch_id)) {
        echo json_encode(['success' => false, 'message' => 'Batch ID is required']);
        return;
    }
    
    $stmt = $conn->prepare("DELETE FROM batches WHERE id = ?");
    $stmt->bind_param("i", $batch_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Batch deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete batch']);
    }
    $stmt->close();
}

$conn->close();
?>
