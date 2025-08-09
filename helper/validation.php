<?php

function validateTaskInput($data) {
    $errors = [];

  
    if (empty($data['title'])) {
        $errors[] = "Title is required.";
    } elseif (strlen($data['title']) > 255) {
        $errors[] = "Title must not exceed 255 characters.";
    }

   
    $allowed_priorities = ['high', 'medium', 'low'];
    if (empty($data['priority'])) {
        $errors[] = "Priority is required.";
    } elseif (!in_array($data['priority'], $allowed_priorities)) {
        $errors[] = "Invalid priority value.";
    }

    return $errors;
}
