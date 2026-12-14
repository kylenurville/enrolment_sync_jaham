<?php

header('Content-Type: application/json');

echo json_encode([
    'message' => 'Enrolment Sync API is running!',
    'status' => 'success'
]);