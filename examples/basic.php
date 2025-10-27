<?php

require_once __DIR__ . '/../vendor/autoload.php';

use AnTemplate\AnTemplate;

// Initialize template engine
$templates = new AnTemplate(
    templatesPath: __DIR__ . '/templates',
    cachePath: __DIR__ . '/cache',
    cacheEnabled: true
);

// Add some global data
$templates->shareMany([
    'app_name' => 'AnTemplate Demo',
    'version' => '1.0.0'
]);

// Example data
$user = (object) [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'isActive' => true
];

$posts = [
    (object) ['title' => 'Getting Started', 'content' => 'Welcome to our blog!'],
    (object) ['title' => 'Advanced Features', 'content' => 'Learn about components...'],
];

try {
    // Render a template
    echo $templates->render('welcome', [
        'user' => $user,
        'posts' => $posts,
        'title' => 'Welcome to AnTemplate'
    ]);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
