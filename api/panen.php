<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/json_response.php';

$pdo = getDb();
$method = $_SERVER['REQUEST_METHOD'];

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

if ($method === 'GET') {
    $sql = 'SELECT panen.id, panen.petani_id, petani.nama AS nama_petani,
                   panen.tanggal_panen, panen.jumlah_panen_kg
            FROM panen JOIN petani ON petani.id = panen.petani_id
            ORDER BY panen.tanggal_panen DESC';
    $stmt = $pdo->query($sql);
    json_response(200, ['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

if ($method === 'POST') {
    $body = readJsonBody();
    $petaniId = (int)($body['petani_id'] ?? 0);
    $tanggal = trim((string)($body['tanggal_panen'] ?? ''));
    $jumlahRaw = $body['jumlah_panen_kg'] ?? null;

    $check = $pdo->prepare('SELECT id FROM petani WHERE id = ?');
    $check->execute([$petaniId]);
    if (!$check->fetch()) {
        json_response(422, ['error' => 'petani_tidak_ditemukan']);
    }

    if ($tanggal === '' || !DateTime::createFromFormat('Y-m-d', $tanggal)) {
        json_response(422, ['error' => 'tanggal_tidak_valid']);
    }

    if (!is_numeric($jumlahRaw) || (float)$jumlahRaw <= 0) {
        json_response(422, ['error' => 'jumlah_tidak_valid']);
    }
    $jumlah = (float)$jumlahRaw;

    $stmt = $pdo->prepare('INSERT INTO panen (petani_id, tanggal_panen, jumlah_panen_kg) VALUES (?, ?, ?)');
    $stmt->execute([$petaniId, $tanggal, $jumlah]);
    $newId = (int)$pdo->lastInsertId();

    $nameStmt = $pdo->prepare('SELECT nama FROM petani WHERE id = ?');
    $nameStmt->execute([$petaniId]);
    $namaPetani = (string)$nameStmt->fetchColumn();

    json_response(201, ['data' => [
        'id' => $newId, 'petani_id' => $petaniId, 'nama_petani' => $namaPetani,
        'tanggal_panen' => $tanggal, 'jumlah_panen_kg' => $jumlah,
    ]]);
}

json_response(405, ['error' => 'method_not_allowed']);
