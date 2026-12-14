<?php

declare(strict_types=1);

class CsvParser
{
    private const REQUIRED_COLUMNS = [
        'email',
        'first_name',
        'last_name',
        'course_code',
        'role',
        'starts_at',
        'ends_at',
        'status',
        'source_updated_at',
    ];

    public function parse(string $file_path): Generator
    {
        $file = fopen($file_path, 'r');

        if ($file === false) {
            throw new RuntimeException('Unable to open CSV file.');
        }

        try {
            $headers = fgetcsv($file, null, ',', '"', '');

            if ($headers === false) {
                throw new RuntimeException('CSV file is empty.');
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

            $headers = array_map(
                static fn (string $header): string => trim($header),
                $headers
            );

            $missing_columns = array_diff(
                self::REQUIRED_COLUMNS,
                $headers
            );

            if ($missing_columns !== []) {
                throw new RuntimeException(
                    'Missing CSV columns: ' . implode(', ', $missing_columns)
                );
            }

            $row_number = 1;

            while (($values = fgetcsv($file, null, ',', '"', '')) !== false) {
                $row_number++;

                if ($values === [null]) {
                    continue;
                }

                $row = [];

                foreach ($headers as $index => $header) {
                    $row[$header] = $values[$index] ?? null;
                }

                yield [
                    'row_number' => $row_number,
                    'data' => $row,
                ];
            }
        } finally {
            fclose($file);
        }
    }
}
