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
    $stmt = $pdo->query('SELECT id, id_petani, nama, alamat, luas_lahan FROM petani ORDER BY nama');
    json_response(200, ['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

if ($method === 'POST' || $method === 'PUT') {
    $body = readJsonBody();
    $nama = trim((string)($body['nama'] ?? ''));
    $idPetani = trim((string)($body['id_petani'] ?? ''));
    $alamat = trim((string)($body['alamat'] ?? ''));
    $luasRaw = $body['luas_lahan'] ?? null;

    if ($nama === '') {
        json_response(422, ['error' => 'validasi', 'field' => 'nama']);
    }
    if ($idPetani === '') {
        json_response(422, ['error' => 'validasi', 'field' => 'id_petani']);
    }
    $luasLahan = null;
    if ($luasRaw !== null && $luasRaw !== '') {
        if (!is_numeric($luasRaw) || (float)$luasRaw < 0) {
            json_response(422, ['error' => 'validasi', 'field' => 'luas_lahan']);
        }
        $luasLahan = (float)$luasRaw;
    }

    if ($method === 'POST') {
        try {
            $stmt = $pdo->prepare('INSERT INTO petani (id_petani, nama, alamat, luas_lahan) VALUES (?, ?, ?, ?)');
            $stmt->execute([$idPetani, $nama, $alamat, $luasLahan]);
            $newId = (int)$pdo->lastInsertId();
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
                json_response(409, ['error' => 'id_duplikat']);
            }
            throw $e;
        }
        json_response(201, ['data' => [
            'id' => $newId, 'id_petani' => $idPetani, 'nama' => $nama,
            'alamat' => $alamat, 'luas_lahan' => $luasLahan,
        ]]);
    }

    // PUT
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        json_response(422, ['error' => 'validasi', 'field' => 'id']);
    }
    $check = $pdo->prepare('SELECT id FROM petani WHERE id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) {
        json_response(404, ['error' => 'not_found']);
    }
    try {
        $stmt = $pdo->prepare('UPDATE petani SET id_petani=?, nama=?, alamat=?, luas_lahan=? WHERE id=?');
        $stmt->execute([$idPetani, $nama, $alamat, $luasLahan, $id]);
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
            json_response(409, ['error' => 'id_duplikat']);
        }
        throw $e;
    }
    json_response(200, ['data' => [
        'id' => $id, 'id_petani' => $idPetani, 'nama' => $nama,
        'alamat' => $alamat, 'luas_lahan' => $luasLahan,
    ]]);
}

if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        json_response(422, ['error' => 'validasi', 'field' => 'id']);
    }
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM panen WHERE petani_id = ?');
    $countStmt->execute([$id]);
    if ((int)$countStmt->fetchColumn() > 0) {
        json_response(409, ['error' => 'masih_ada_panen']);
    }
    $del = $pdo->prepare('DELETE FROM petani WHERE id = ?');
    $del->execute([$id]);
    json_response(200, ['ok' => true]);
}

json_response(405, ['error' => 'method_not_allowed']);
