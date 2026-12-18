<?php

declare(strict_types=1);

namespace Tracker;

final class MarkdownRenderer
{
    /** @param array<string, array{merged: int, open: int, closed: int}> $rows */
    public function render(string $user, array $rows, int $total, bool $partial): string
    {
        $merged = array_sum(array_column($rows, 'merged'));
        $open = array_sum(array_column($rows, 'open'));
        $closed = array_sum(array_column($rows, 'closed'));
        $n = $merged + $open + $closed;
        $out = "# Public pull requests · @$user\n\n";
        if ($partial || $n !== $total) {
            $out .= "> **Partial results.** Showing $n of $total search matches. GitHub Search returns at most 1,000 per query and may time out.\n\n";
        }
        $out .= "**$n PRs** across **" . count($rows) . " repositories** · $merged merged · $open open · $closed closed without merge\n\n";
        if (!$rows) {
            return $out;
        }
        $out .= "| Repository | Merged | Open | Closed unmerged | Total |\n|---|---:|---:|---:|---:|\n";
        foreach ($rows as $repo => $counts) {
            $link = "https://github.com/$repo/pulls?q=is%3Apr+author%3A$user";
            $out .= "| [$repo]($link) | {$counts['merged']} | {$counts['open']} | {$counts['closed']} | " . array_sum($counts) . " |\n";
        }

        return $out;
    }
}
