<?php
session_start();
require_once __DIR__ . '/../src/functions.php';

$dataPath = __DIR__ . '/../data/notes.json';
$notesFileOk = is_file($dataPath) && is_array(json_decode((string)file_get_contents($dataPath), true));
$notes = loadJson($dataPath);
$users = loadJson(__DIR__ . '/../data/users.json');
$scenarios = loadJson(__DIR__ . '/../data/session_scenarios.json');
$_SESSION['display_name'] = $_SESSION['display_name'] ?? 'Гость';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        if ($title !== '') {
            $ids = array_column($notes, 'id');
            $notes[] = ['id' => $ids ? max($ids) + 1 : 1, 'title' => $title, 'done' => false];
            saveJson($dataPath, $notes);
        }
    } elseif ($action === 'set_name') {
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') $_SESSION['display_name'] = $name;
    } elseif ($action === 'clear_name') {
        $_SESSION['display_name'] = 'Гость';
    }
    header('Location: index.php?page=' . urlencode($_GET['page'] ?? 'notes'));
    exit;
}
$page = $_GET['page'] ?? 'notes';
if ($page === 'scenarios') {
    render('scenarios', ['scenarios' => $scenarios, 'name' => $_SESSION['display_name']]);
} elseif ($page === 'notes') {
    render('notes', ['notesFileOk' => $notesFileOk, 'notes' => $notes, 'users' => $users, 'name' => $_SESSION['display_name']]);
} else {
    http_response_code(404);
    render('404', []);
}
