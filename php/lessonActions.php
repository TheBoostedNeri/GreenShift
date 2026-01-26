<?php
include '../../Private/ConnectionGreenshift.php';
session_start();

if (!isset($_SESSION['userid'])) {
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit;
}

$studentId = $_SESSION['StudentId'] ?? null;
$lessonId = $_POST['lessonId'] ?? null;
$action = $_POST['action'] ?? null;

if ($action === 'cancel') {

    $stmt = $pdo->prepare("
        SELECT DateTime FROM drivinglessons
        WHERE LessonId = :lessonId AND StudentLessonId = :studentId
    ");
    $stmt->execute([
        'lessonId' => $lessonId,
        'studentId' => $studentId
    ]);

    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lesson) {
        echo json_encode(['success'=>false,'message'=>'Lesson not found']);
        exit;
    }

    if (strtotime($lesson['DateTime']) - time() < 86400) {
        echo json_encode([
            'success'=>false,
            'message'=>'Lesson can no longer be cancelled.'
        ]);
        exit;
    }

    $pdo->prepare("DELETE FROM drivinglessons WHERE LessonId=:id")
        ->execute(['id'=>$lessonId]);

    echo json_encode(['success'=>true,'message'=>'Lesson cancelled']);
}
