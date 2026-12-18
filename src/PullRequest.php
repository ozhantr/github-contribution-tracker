<?php

declare(strict_types=1);

namespace Tracker;

final readonly class PullRequest
{
    public function __construct(public string $repository, public PullRequestStatus $status)
    {
        if (!preg_match('~^[a-zA-Z0-9_.-]+/[a-zA-Z0-9_.-]+$~D', $repository)) {
            throw new \InvalidArgumentException('Unexpected repository name');
        }
    }

    /** @param array<string, mixed> $item */
    public static function fromSearch(array $item): self
    {
        $url = $item['repository_url'] ?? null;
        $pr = $item['pull_request'] ?? null;
        if (!is_string($url) || !str_starts_with($url, 'https://api.github.com/repos/') || !is_array($pr)) {
            throw new \UnexpectedValueException('Invalid pull request');
        }

        $status = !empty($pr['merged_at']) ? PullRequestStatus::Merged : match ($item['state'] ?? null) {
            'open' => PullRequestStatus::Open,
            'closed' => PullRequestStatus::Closed,
            default => throw new \UnexpectedValueException('Unknown pull request state'),
        };

        return new self(substr($url, strlen('https://api.github.com/repos/')), $status);
    }
}
