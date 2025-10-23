<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$ticket_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT t.*, tr.*, c.name as company_name, u.username, u.email
                      FROM tickets t
                      JOIN trips tr ON t.trip_id = tr.id
                      JOIN companies c ON tr.company_id = c.id
                      JOIN users u ON t.user_id = u.id
                      WHERE t.id = ? AND t.user_id = ?");
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch();

if (!$ticket) {
    setMessage('error', 'Bilet bulunamadı');
    redirect('user/my-tickets.php');
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="bilet-' . $ticket_id . '.pdf"');

$company = $ticket['company_name'];
$passenger = $ticket['username'];
$from = $ticket['from_city'];
$to = $ticket['to_city'];
$date = date('d.m.Y', strtotime($ticket['date']));
$time = substr($ticket['time'], 0, 5);
$seat = $ticket['seat_number'];
$price = number_format($ticket['price'], 2);
$status = $ticket['status'] == 'active' ? 'GECERLI' : 'IPTAL';

$pdf = "%PDF-1.4
1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj
2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj
3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R/F2 6 0 R>>>>>>endobj
4 0 obj<</Length 1200>>stream
BT
/F2 28 Tf 0.2 0.4 0.8 rg 50 800 Td (OTOBUS BILETI) Tj
0 0 0 rg /F1 10 Tf 450 800 Td (#$ticket_id) Tj

/F2 14 Tf 50 760 Td (YOLCU BILGILERI) Tj
0.9 0.9 0.9 rg 50 755 500 -1 re f
0 0 0 rg /F1 11 Tf 50 735 Td (Ad Soyad:) Tj /F2 11 Tf 150 735 Td ($passenger) Tj

/F2 14 Tf 50 700 Td (SEFER BILGILERI) Tj
0.9 0.9 0.9 rg 50 695 500 -1 re f
0 0 0 rg /F1 11 Tf 50 675 Td (Firma:) Tj /F2 11 Tf 150 675 Td ($company) Tj
/F1 11 Tf 50 655 Td (Kalkis:) Tj /F2 11 Tf 150 655 Td ($from) Tj
/F1 11 Tf 50 635 Td (Varis:) Tj /F2 11 Tf 150 635 Td ($to) Tj
/F1 11 Tf 50 615 Td (Tarih:) Tj /F2 11 Tf 150 615 Td ($date) Tj
/F1 11 Tf 50 595 Td (Saat:) Tj /F2 11 Tf 150 595 Td ($time) Tj

/F2 14 Tf 50 560 Td (BILET DETAYLARI) Tj
0.9 0.9 0.9 rg 50 555 500 -1 re f
0 0 0 rg /F1 11 Tf 50 535 Td (Koltuk No:) Tj /F2 16 Tf 0.8 0.2 0.2 rg 150 535 Td ($seat) Tj
0 0 0 rg /F1 11 Tf 50 510 Td (Fiyat:) Tj /F2 14 Tf 0 0.6 0 rg 150 510 Td ($price TL) Tj
0 0 0 rg /F1 11 Tf 50 485 Td (Durum:) Tj /F2 12 Tf 0.2 0.7 0.2 rg 150 485 Td ($status) Tj

0 0 0 rg /F1 9 Tf 50 100 Td (Bu bilet gecerli bir seyahat belgesidir.) Tj
50 85 Td (Lutfen seyahat sirasinda yanınızda bulundurunuz.) Tj
50 70 Td (Bilet iptali icin seyahatten en az 1 saat once basvurunuz.) Tj

0.8 0.8 0.8 rg 50 50 500 -80 re f
0 0 0 rg /F1 8 Tf 60 35 Td (Bilet Satin Alma Platformu - www.bilet.com) Tj
ET
endstream endobj
5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj
6 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica-Bold>>endobj
xref
0 7
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000258 00000 n 
0000001510 00000 n 
0000001577 00000 n 
trailer<</Size 7/Root 1 0 R>>
startxref
1649
%%EOF";

echo $pdf;
