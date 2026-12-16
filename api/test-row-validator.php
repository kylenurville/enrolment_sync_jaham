<?php

declare(strict_types=1);

require_once __DIR__ . '/src/CsvParser.php';
require_once __DIR__ . '/src/RowValidator.php';
require_once __DIR__ . '/src/FileValidator.php';

$parser = new CsvParser();
$row_validator = new RowValidator();
$file_validator = new FileValidator();

$file_path = __DIR__ . '/enrolments_sample.csv';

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

$results = $file_validator->validate($records);
// print_r($results);

foreach ($results as $record) {
    echo "Row {$record['row_number']}: ";

    if (!$record['valid']) {
        echo "INVALID" . PHP_EOL;
        print_r($record['errors']);
    } elseif (isset($record['reason'])) {
        echo strtoupper($record['reason']) . PHP_EOL;
    } else {
        echo "PENDING" . PHP_EOL;
    }

    echo PHP_EOL;
}

// $invalid_rows = implode(', ', $invalid_rows);

// echo "------------------------" . PHP_EOL;
// echo "Valid rows: {$valid_count}" . PHP_EOL;
// echo "Invalid rows: {$invalid_count} [$invalid_rows]" . PHP_EOL;