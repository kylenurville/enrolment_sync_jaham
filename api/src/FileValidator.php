<?php

declare(strict_types=1);

class FileValidator
{
    public function validate(array $records): array
    {
        $role_groups = [];
        $enrolment_groups = [];

        // First pass: Group valid records by email and course.
        foreach ($records as $index => $record) {
            if (!$record['valid']) {
                continue;
            }

            $email = $record['data']['email'];
            $course_code = $record['data']['course_code'];

            $key = $email . '|' . $course_code;

            $role_groups[$key][$record['data']['role']][] = $index;
        }

        // Second pass: Mark every row with conflicting roles.
        foreach ($role_groups as $roles) {
            if (count($roles) <= 1) {
                continue;
            }

            foreach ($roles as $indexes) {
                foreach ($indexes as $index) {
                    $records[$index]['eligible'] = false;
                    $records[$index]['reason'] = 'role_conflict_in_file';
                }
            }
        }

        // Third pass: Group records by email, course, and role.
        foreach ($records as $index => $record) {
            if (!$record['valid']) {
                continue;
            }

            if (isset($records[$index]['reason'])) {
                continue;
            }

            $email = $record['data']['email'];
            $course_code = $record['data']['course_code'];
            $role = $record['data']['role'];

            $key = $email . '|' . $course_code . '|' . $role;

            $enrolment_groups[$key][] = $index;
        }

        // Fourth pass: Detect duplicates and stale source records.
        foreach ($enrolment_groups as $indexes) {
            if (count($indexes) <= 1) {
                continue;
            }

            $first_index = $indexes[0];

            foreach ($indexes as $position => $index) {
                if ($position === 0) {
                    continue;
                }
                
                $later_date = $records[$index]['data']['source_updated_at'];
                $earlier_date = $records[$first_index]['data']['source_updated_at'];

                $records[$index]['eligible'] = false;

                if ($later_date < $earlier_date) {
                    $records[$index]['reason'] = 'stale_source';
                } else {
                    $records[$index]['reason'] = 'duplicate_in_file';
                }
            }
        }
        
        // Mark records that passed all.
        foreach ($records as $index => $record) {
            if ($record['valid'] && !isset($records[$index]['reason'])) {
                $records[$index]['eligible'] = true;
                $records[$index]['reason'] = 'ok';
            }
        }

        return $records;
    }
}