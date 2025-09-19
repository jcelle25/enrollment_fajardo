<?php
header('Content-Type: application/json');
require '../dbcon.php';

try {
  
    $stmt = $pdo->query("SELECT 
    e.enrollment_id AS enroll_id,
    s.first_name,
    s.middle_name,
    s.last_name,
    p.program_name,
    sub.subject_name,
    sem.sem_name,
    y.year_from,
    y.year_to
FROM enrollments e
LEFT JOIN student_tbl s ON e.stud_id = s.stud_id
LEFT JOIN program_tbl p ON s.program_id = p.program_id
LEFT JOIN subject_tbl sub ON e.subject_id = sub.subject_id
LEFT JOIN semester_tbl sem ON e.sem_id = sem.sem_id
LEFT JOIN year_tbl y ON sem.year_id = y.year_id
ORDER BY e.enrollment_id;
");
    $enrollments = $stmt->fetchAll();
    echo json_encode(['success' => true, 'data' => $enrollments]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch enrollments: ' . $e->getMessage()]);
}
?>