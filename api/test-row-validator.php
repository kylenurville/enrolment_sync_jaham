<?php

declare(strict_types=1);

require_once __DIR__ . '/src/CsvParser.php';
require_once __DIR__ . '/src/RowValidator.php';

$parser = new CsvParser();
$row_validator = new RowValidator();

$file_path = __DIR__ . '/enrolments_sample.csv';


$valid_count = 0;
$invalid_count = 0;
$invalid_rows = [];

foreach ($parser->parse($file_path) as $record) {
    $result = $row_validator->validate($record['data']);

    echo "Row {$record['row_number']}: ";

    if ($result['valid']) {
        $valid_count++;

        echo "VALID" . PHP_EOL;
        print_r($result['data']);
    } else {
        $invalid_count++;
        $invalid_rows[] = $record['row_number'];

        echo "INVALID" . PHP_EOL;
        print_r($result['errors']);
    }

    echo PHP_EOL;
}
$invalid_rows = implode(', ', $invalid_rows);

echo "------------------------" . PHP_EOL;
echo "Valid rows: {$valid_count}" . PHP_EOL;
echo "Invalid rows: {$invalid_count} [$invalid_rows]" . PHP_EOL;