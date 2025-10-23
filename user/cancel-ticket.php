<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$ticket_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT t.*, tr.date, tr.time FROM tickets t 
                      JOIN trips tr ON t.trip_id = tr.id 
                      WHERE t.id = ? AND t.user_id = ? AND t.status = 'active'");
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch();

if (!$ticket) {
    setMessage('error', 'Bilet bulunamadı');
    redirect('user/my-tickets.php');
}

$trip_datetime = strtotime($ticket['date'] . ' ' . $ticket['time']);
if (($trip_datetime - time()) <= 3600) {
    setMessage('error', 'Kalkışa 1 saatten az kaldığı için bilet iptal edilemez');
    redirect('user/my-tickets.php');
}

$db->beginTransaction();
try {
    $stmt = $db->prepare("UPDATE tickets SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$ticket_id]);
    
    $stmt = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->execute([$ticket['price'], $_SESSION['user_id']]);
    
    $_SESSION['balance'] += $ticket['price'];
    
    $db->commit();
    setMessage('success', 'Bilet iptal edildi. ' . number_format($ticket['price'], 2) . ' ₺ hesabınıza iade edildi.');
} catch(Exception $e) {
    $db->rollBack();
    setMessage('error', 'Bilet iptal edilirken hata oluştu');
}

redirect('user/my-tickets.php');
