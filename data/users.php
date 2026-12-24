<?php
/**
 * CourtBook - User Accounts
 * Three test accounts for Practical Work 1
 */

return [
    [
        'username' => 'admin',
        'password' => password_hash('Admin@123', PASSWORD_DEFAULT),
        'name' => 'CourtBook Admin'
    ],
    [
        'username' => 'student1',
        'password' => password_hash('Student@123', PASSWORD_DEFAULT),
        'name' => 'Student One'
    ],
    [
        'username' => 'student2',
        'password' => password_hash('Student@456', PASSWORD_DEFAULT),
        'name' => 'Student Two'
    ]
];