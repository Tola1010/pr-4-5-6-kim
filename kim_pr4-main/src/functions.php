
<?php

function loadEmployees(string $path): array {
    $employees = [];

    if (!is_file($path)) {
        return $employees;
    }

    $file = fopen($path, 'r');

    if (!$file) {
        return $employees;
    }

    $headers = fgetcsv($file, 0, ';', '"', '');

    while (($row = fgetcsv($file, 0, ';', '"', '')) !== false) {
        if (count($row) === count($headers)) {
            $employees[] = array_combine($headers, $row);
        }
    }

    fclose($file);

    return $employees;
}


function validateInput(array $input): array {
    $result = [
        'name' => trim($input['name'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'department' => trim($input['department'] ?? ''),
        'experience' => trim($input['experience'] ?? ''),
        'errors' => []
    ];
    if ($result['name'] === '') $result['errors'][] = 'Введите имя.';
    if (strlen($result['name']) > 80) $result['errors'][] = 'Имя слишком длинное.';
    if (!filter_var($result['email'], FILTER_VALIDATE_EMAIL)) $result['errors'][] = 'Введите корректный email.';
    if ($result['department'] === '') $result['errors'][] = 'Укажите отдел.';
    if ($result['experience'] === '' || !filter_var($result['experience'], FILTER_VALIDATE_INT)
        || (int)$result['experience'] < 0 || (int)$result['experience'] > 60) {
        $result['errors'][] = 'Стаж должен быть от 0 до 60 лет.';
    }
    return $result;
}

function loadFormCases(string $path): array {
    if (!is_file($path)) return [];
    $cases = json_decode(file_get_contents($path), true);
    return is_array($cases) ? $cases : [];
}
