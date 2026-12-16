<?php

declare(strict_types=1);

class RowValidator
{
    private const REQUIRED_FIELDS = [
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

    private const ALLOWED_ROLES = [
        'student',
        'teacher',
        'assistant',
    ];

    private const DATE_FIELDS = [
        'starts_at',
        'ends_at',
        'source_updated_at',
    ];

    private const ALLOWED_STATUSES = [
        'active',
        'suspended',
    ];

    public function validate(array $row): array
    {
        $errors = [];

        // -----------------------------------------------------
        // Normalize input: trim whitespace from all fields.
        // -----------------------------------------------------
        
        foreach ($row as $field => $value) {
            if (is_string($value)){
                $row[$field] = trim($value);
            }
        }

        // -----------------------------------------------------
        // First-pass validation: missing_field, invalid_email,
        // bad_date, ends_before_start
        // -----------------------------------------------------

        // missing_field: Check if any field is empty or contains whitespace only.
        foreach (self::REQUIRED_FIELDS as $field) {
            if (!isset($row[$field]) || $row[$field] === '') {
                $errors[] = [
                    'reason' => 'missing_field',
                    'field' => $field,
                ];
            }
        }

        // invalid_email: Normalize and validate email.
        if (isset($row['email']) && $row['email'] !== '') {
            $row['email'] = strtolower($row['email']);
    
            if (filter_var($row['email'], FILTER_VALIDATE_EMAIL) === false) {
                $errors[] = [
                    'reason' => 'invalid_email',
                    'field' => 'email',
                ];
            }
        }

        // Normalize names.
        foreach (['first_name', 'last_name'] as $field) {
            if (isset($row[$field])) {
                // Collapse multiple spaces inside names
                $row[$field] = preg_replace('/\s+/', ' ', $row[$field]);
            }
        }

        // Validate role
        if (isset($row['role']) && !in_array($row['role'], self::ALLOWED_ROLES, true)) {
            $errors[] = [
                'reason' => 'missing_field',
                'field' => 'role',
            ];
        }

        // Validate status
        if (isset($row['status']) && !in_array($row['status'], self::ALLOWED_STATUSES, true)) {
            $errors[] = [
                'reason' => 'missing_field',
                'field' => 'status',
            ];
        }

        // bad_date: Validate dates using Pacific/Auckland local time.
        $timezone = new DateTimeZone('Pacific/Auckland');
        $utc = new DateTimeZone('UTC');
        $dates = [];

        foreach (self::DATE_FIELDS as $field) {
            // Skip date parsing if empty.
            if (!isset($row[$field]) || $row[$field] === '') {
                continue;
            }

            // Interpret the input using the specified format using Pacific/Auckland local time
            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d\TH:i:s',
                $row[$field],
                $timezone
            );

            $date_errors = DateTimeImmutable::getLastErrors();

            if ($date === false || 
                ($date_errors !== false && ($date_errors['warning_count'] > 0 || $date_errors['error_count'] > 0)) || 
                $date->format('Y-m-d\TH:i:s') !== $row[$field]
            ) {
                $errors[] = [
                    'reason' => 'bad_date',
                    'field' => $field
                ];

                continue;
            }
            
            $dates[$field] = $date;
        }

        // ends_before_start: Check date range.
        if (isset($dates['starts_at'], $dates['ends_at']) && 
            $dates['ends_at'] < $dates['starts_at']
        ) {
            $errors[] = [
                'reason' => 'ends_before_start',
                'field' => 'ends_at'
            ];
        }

        // Convert valid dates to UTC.
        foreach ($dates as $field => $date) {
            $row[$field] = $date
                            ->setTimezone($utc)
                            ->format('Y-m-d H:i:sP');
        }
        
        return [
            'valid' => $errors === [],
            'data' => $row,
            'errors' => $errors,
        ];
    }
}