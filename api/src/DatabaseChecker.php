<?php

declare(strict_types=1);

class DatabaseChecker
{
    public function __construct(private PDO $db)
    {
        
    }

    public function check(array $records): array
    {
        $sql = "SELECT * 
                FROM enrolments 
                WHERE email = :email 
                AND course_code = :course_code";
        $statement = $this->db->prepare($sql);

        foreach ($records as $index => $record) {
            // Only check records that passed the file validation.
            if (!$record['eligible']) {
                continue;
            }

            $statement->execute([
                'email' => $record['data']['email'],
                'course_code' => $record['data']['course_code'],
            ]);

            $existing = $statement->fetch();

            $records[$index]['existing'] = $existing ?: null;

            if ($existing === false) {
                $records[$index]['action'] = 'create';
                $records[$index]['reason'] = 'ok';
            }
        }

        return $records;
    }
}