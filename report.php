<?php

declare(strict_types=1);

use Tracker\ContributionService;
use Tracker\MarkdownRenderer;
use Tracker\PullRequest;

require_once __DIR__ . '/src/bootstrap.php';

// Keep the original CLI and fixture-based smoke test working.
$script = $_SERVER['SCRIPT_FILENAME'] ?? null;
if (is_string($script) && realpath($script) === __FILE__) {
    require __DIR__ . '/bin/report.php';
}

/** @param array<int, array<string, mixed>> $items */
function report(string $user, array $items, int $total, bool $partial): string
{
    $requests = array_map(PullRequest::fromSearch(...), array_values($items));
    $rows = (new ContributionService())->group($requests);

    return (new MarkdownRenderer())->render($user, $rows, $total, $partial);
}
