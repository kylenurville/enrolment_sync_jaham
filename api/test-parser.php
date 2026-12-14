<?php

declare(strict_types=1);

require_once __DIR__ . '/src/CsvParser.php';

$parser = new CsvParser();

$file_path = __DIR__ . '/enrolments_sample.csv';

$count = 0;

foreach ($parser->parse($file_path) as $record) {
    $count++;

    echo "Row {$record['row_number']}: ";
    echo $record['data']['email'] . ' - ';
    echo $record['data']['course_code'] . PHP_EOL;
}

echo PHP_EOL;
echo "Total records: {$count}" . PHP_EOL;
