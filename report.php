<?php
declare(strict_types=1);

function report(string $user, array $items, int $total, bool $partial): string
{
    $rows = [];
    $counts = [0, 0, 0];
    foreach ($items as $pr) {
        $repo = substr($pr['repository_url'], strlen('https://api.github.com/repos/'));
        if (!preg_match('~^[a-zA-Z0-9_.-]+/[a-zA-Z0-9_.-]+$~D', $repo)) {
            throw new RuntimeException('Unexpected repository name');
        }
        $index = !empty($pr['pull_request']['merged_at']) ? 0 : ($pr['state'] === 'open' ? 1 : 2);
        $rows[$repo] ??= [0, 0, 0];
        $rows[$repo][$index]++;
        $counts[$index]++;
    }
    ksort($rows, SORT_NATURAL | SORT_FLAG_CASE);
    [$merged, $open, $closed] = $counts;
    $n = count($items);
    $out = "# Public pull requests · @$user

";
    if ($partial || $n !== $total) {
        $out .= "> **Partial results.** Showing $n of $total search matches. GitHub Search returns at most 1,000 per query and may time out.

";
    }
    $out .= "**$n PRs** across **" . count($rows) . " repositories** · $merged merged · $open open · $closed closed without merge

";
    if (!$n) {
        return $out;
    }
    $out .= "| Repository | Merged | Open | Closed unmerged | Total |
|---|---:|---:|---:|---:|
";
    foreach ($rows as $repo => [$m, $o, $c]) {
        $out .= "| [$repo](https://github.com/$repo/pulls?q=is%3Apr+author%3A$user) | $m | $o | $c | " . ($m + $o + $c) . " |
";
    }
    return $out;
}

function run(): void
{
    $user = (string) getenv('REPORT_USER');
    if (!preg_match('/^[a-zA-Z0-9_-]+$/D', $user) || !getenv('GH_TOKEN')) {
        throw new RuntimeException('Missing Actions identity or token');
    }
    $items = [];
    $partial = false;
    $query = rawurlencode("is:pr is:public author:$user");
    for ($page = 1; $page <= 10; $page++) {
        $endpoint = "search/issues?q=$query&sort=created&order=desc&per_page=100&page=$page";
        $json = shell_exec('gh api ' . escapeshellarg($endpoint));
        $data = json_decode((string) $json, true, 512, JSON_THROW_ON_ERROR);
        if (!isset($data['items'], $data['total_count'])) {
            throw new RuntimeException('GitHub search failed');
        }
        $total = $data['total_count'];
        $partial = $partial || $data['incomplete_results'];
        foreach ($data['items'] as $pr) {
            $items[$pr['id']] = $pr;
        }
        if (count($data['items']) < 100 || count($items) >= $total) {
            break;
        }
    }
    $summary = report($user, $items, $total, $partial);
    if (file_put_contents(getenv('GITHUB_STEP_SUMMARY'), $summary, FILE_APPEND) === false) {
        throw new RuntimeException('Could not write summary');
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    run();
}
