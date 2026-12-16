<?php

declare(strict_types=1);

require_once __DIR__ . '/src/CsvParser.php';
require_once __DIR__ . '/src/RowValidator.php';
require_once __DIR__ . '/src/FileValidator.php';
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/DatabaseChecker.php';

$parser = new CsvParser();
$row_validator = new RowValidator();
$file_validator = new FileValidator();

$file_path = __DIR__ . '/enrolments_sample.csv';

// 1. Parse CSV and validate rows.
$records = [];
$valid_count = 0;
$invalid_count = 0;
$invalid_rows = [];

foreach ($parser->parse($file_path) as $record) {
    $result = $row_validator->validate($record['data']);

    $records[] = [
        'row_number' => $record['row_number'],
        'valid' => $result['valid'],
        'data' => $result['data'],
        'errors' => $result['errors'],
    ];

    // echo "Row {$record['row_number']}: ";

    // if ($result['valid']) {
    //     $valid_count++;

    //     echo "VALID" . PHP_EOL;
    //     print_r($result['data']);
    // } else {
    //     $invalid_count++;
    //     $invalid_rows[] = $record['row_number'];

    //     echo "INVALID" . PHP_EOL;
    //     print_r($result['errors']);
    // }

    // echo PHP_EOL;
}

// 2. Validate records against other rows in the CSV.
$results = $file_validator->validate($records);

// 3. Check eligible records against the db.
$db = Database::connect();
$database_checker = new DatabaseChecker($db);
$results = $database_checker->check($results);

// 4. Display results.
foreach ($results as $record) {
    echo "Row {$record['row_number']}: ";

    if (!$record['valid']) {
        echo "INVALID" . PHP_EOL;
        print_r($record['errors']);
    } elseif (!$record['eligible']) {
        echo strtoupper($record['reason']) . PHP_EOL;
        echo $record['data']['first_name'] . PHP_EOL;
    } elseif (isset($record['action'])) {
        echo strtoupper($record['action']) . PHP_EOL;
        echo "Reason: {$record['reason']}" . PHP_EOL;
    } else {
        echo "FOUND IN DATABASE" . PHP_EOL;
    }

    echo PHP_EOL;
}