// Перевіряємо, чи був запис за сьогодні
$stmt = $pdo->prepare("SELECT id FROM daily_logs WHERE user_id = ? AND log_date = CURRENT_DATE");
$stmt->execute([$_SESSION['user_id']]);
$already_done = $stmt->fetch();

if ($already_done) {
    echo json_encode(['can_proceed' => false, 'message' => 'Ти вже заповнював щоденник сьогодні! Повертайся завтра.']);
} else {
    // Віддаємо 10 випадкових питань
    $questions = $pdo->query("SELECT * FROM panic_questions ORDER BY RAND() LIMIT 10")->fetchAll();
    echo json_encode(['can_proceed' => true, 'questions' => $questions]);
}