<?php
require_once "config.php";
require_login();
if (!is_admin() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403); exit("Access denied.");
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$allowed = ['Pending','In Progress','Completed'];
if ($id && in_array($status,$allowed,true)) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT user_id,title,status FROM complaints WHERE id=? FOR UPDATE");
        $stmt->execute([$id]);
        $request = $stmt->fetch();

        if ($request && $request['status'] !== $status) {
            $stmt = $pdo->prepare("UPDATE complaints SET status=? WHERE id=?");
            $stmt->execute([$status,$id]);

            if (strpos($request['title'], 'Pickup request — ') === 0) {
                $stmt = $pdo->prepare(
                    "INSERT INTO notifications (user_id, message)
                     VALUES (?, ?)"
                );
                $stmt->execute([
                    $request['user_id'],
                    "Your pickup request #{$id} is now {$status}."
                ]);
            }
        }

        if ($request && $status === 'Completed') {
            $rewardStmt = $pdo->prepare(
                "INSERT IGNORE INTO reward_points (user_id, complaint_id, points)
                 VALUES (?, ?, 10)"
            );
            $rewardStmt->execute([$request['user_id'], $id]);

            if ($rewardStmt->rowCount() === 1) {
                $notificationStmt = $pdo->prepare(
                    "INSERT INTO notifications (user_id, message)
                     VALUES (?, ?)"
                );
                $notificationStmt->execute([
                    $request['user_id'],
                    "You earned 10 CleanCity eco points for completing request #{$id}."
                ]);
            }
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
header("Location: dashboard.php"); exit;
?>