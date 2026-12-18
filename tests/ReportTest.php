<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Tracker\ContributionService;
use Tracker\GitHubClient;
use Tracker\MarkdownRenderer;
use Tracker\PullRequest;
use Tracker\PullRequestStatus;

require_once __DIR__ . '/../src/bootstrap.php';

final class ReportTest extends TestCase
{
    public function testMergedAndClosedAreDistinct(): void
    {
        $items = [];
        foreach ([['two', 'closed', null], ['one', 'open', null], ['one', 'closed', '2026-01-01']] as [$repo, $state, $merged]) {
            $items[] = PullRequest::fromSearch([
                'repository_url' => "https://api.github.com/repos/demo/$repo",
                'state' => $state,
                'pull_request' => ['merged_at' => $merged],
            ]);
        }
        $rows = (new ContributionService())->group($items);
        self::assertSame(['demo/one', 'demo/two'], array_keys($rows));
        self::assertSame(['merged' => 1, 'open' => 1, 'closed' => 0], $rows['demo/one']);
        $text = (new MarkdownRenderer())->render('demo', $rows, 3, false);
        self::assertStringContainsString('1 merged · 1 open · 1 closed without merge', $text);
        self::assertStringContainsString('author%3Ademo) | 1 | 1 | 0 | 2 |', $text);
        self::assertStringNotContainsString('Partial results', $text);
    }

    public function testEmptyReport(): void
    {
        self::assertStringContainsString('**0 PRs**', (new MarkdownRenderer())->render('demo', [], 0, false));
    }

    public function testTruncatedResults(): void
    {
        self::assertStringContainsString('Showing 0 of 1200', (new MarkdownRenderer())->render('demo', [], 1200, false));
    }

    public function testIncompleteResults(): void
    {
        self::assertStringContainsString('Partial results', (new MarkdownRenderer())->render('demo', [], 0, true));
    }

    public function testInvalidRepository(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PullRequest('invalid|name', PullRequestStatus::Open);
    }

    public function testInvalidUser(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new GitHubClient())->search('bad user');
    }
}
