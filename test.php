<?php

declare(strict_types=1);

require __DIR__ . '/report.php';

function check(bool $ok): void
{
    if (!$ok) {
        throw new RuntimeException('Unexpected report output');
    }
}

function fixture(string $repo, string $state, ?string $merged = null): array
{
    return [
        'repository_url' => 'https://api.github.com/repos/' . $repo,
        'state' => $state,
        'pull_request' => ['merged_at' => $merged],
    ];
}

$items = [
    fixture('demo/one', 'closed', '2026-01-01T00:00:00Z'),
    fixture('demo/one', 'open'),
    fixture('demo/two', 'closed'),
];
$text = report('demo', $items, 3, false);
check(str_contains($text, '1 merged · 1 open · 1 closed without merge'));
check(str_contains($text, 'author%3Ademo) | 1 | 1 | 0 | 2 |'));
check(!str_contains($text, 'Partial results'));
check(str_contains(report('demo', [], 0, false), '**0 PRs**'));
check(str_contains(report('demo', $items, 1200, false), 'Showing 3 of 1200'));
check(str_contains(report('demo', $items, 3, true), 'Partial results'));
echo "6 checks passed.
";
