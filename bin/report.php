<?php

declare(strict_types=1);

use Tracker\ContributionService;
use Tracker\GitHubClient;
use Tracker\MarkdownRenderer;

require_once __DIR__ . '/../src/bootstrap.php';

$user = (string) getenv('REPORT_USER');
$path = getenv('GITHUB_STEP_SUMMARY');
if (!$path || !getenv('GH_TOKEN')) {
    throw new RuntimeException('Missing Actions summary path or token');
}
$result = (new GitHubClient())->search($user);
$rows = (new ContributionService())->group($result['items']);
$summary = (new MarkdownRenderer())->render($user, $rows, $result['total'], $result['partial']);
if (file_put_contents($path, $summary, FILE_APPEND) === false) {
    throw new RuntimeException('Could not write summary');
}
