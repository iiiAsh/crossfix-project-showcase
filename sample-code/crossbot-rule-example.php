<?php
/*
| Redacted CrossBot Rule Example
| The full CrossBot logic is private. This shows the basic rule-based idea.
*/

function classify_issue(string $message): array
{
    $text = strtolower($message);

    if (str_contains($text, 'tap') || str_contains($text, 'leak')) {
        return [
            'category' => 'Plumbing',
            'subcategory' => 'Tap Repair',
            'severity' => 'Medium',
            'summary' => 'Possible leaking or dripping tap issue.'
        ];
    }

    if (str_contains($text, 'light') || str_contains($text, 'socket')) {
        return [
            'category' => 'Electrical',
            'subcategory' => 'Light or Socket Issue',
            'severity' => 'Medium',
            'summary' => 'Possible electrical support request.'
        ];
    }

    return [
        'category' => 'General Maintenance',
        'subcategory' => 'Other',
        'severity' => 'Low',
        'summary' => 'General household support request.'
    ];
}
