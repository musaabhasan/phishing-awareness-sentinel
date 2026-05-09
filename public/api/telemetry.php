<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/src/bootstrap.php';

use Sentinel\Database;
use Sentinel\Repository;
use Sentinel\Security\JsonResponder;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponder::send(['accepted' => false, 'message' => 'POST required'], 405);
}

$payload = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($payload)) {
    JsonResponder::send(['accepted' => false, 'message' => 'Valid JSON body required'], 400);
}

$repository = new Repository(Database::connect());
$result = $repository->recordTelemetry($payload);

JsonResponder::send($result, $result['accepted'] ? 200 : 400);
