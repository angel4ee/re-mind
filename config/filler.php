<?php

/*
 * Static filler posts, always shown on the Events / Blog listing pages
 * (before any real posts) and served by the events.show / blog.show routes.
 * Keyed by slug; the translatable text lives in lang/<locale>/filler.php.
 */
return [
    're-mind-project-officially-launched' => ['type' => 'event', 'image' => 'images/filler/launch.jpg'],
    'the-mindful-museum-in-practice' => ['type' => 'event', 'image' => 'images/filler/practice.jpg'],
    'seven-attitudes-of-mindfulness-in-the-museums' => ['type' => 'blog', 'image' => 'images/filler/seven-attitudes.jpg'],
    're-mind-at-creative-europe-grant-holders-meeting-brussels' => [
        'type' => 'event',
        'image' => 'images/filler/brussels.jpg',
        'gallery' => array_map(fn ($n) => "images/filler/brussels/$n.jpg", range(1, 11)),
    ],
];
