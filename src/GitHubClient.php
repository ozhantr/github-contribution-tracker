<?php

declare(strict_types=1);

namespace Tracker;

final class GitHubClient
{
    /** @return array{items: list<PullRequest>, total: int, partial: bool} */
    public function search(string $user): array
    {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/D', $user)) {
            throw new \InvalidArgumentException('Missing or invalid Actions identity');
        }

        $items = [];
        $partial = false;
        $query = rawurlencode("is:pr is:public author:$user");
        $total = 0;
        for ($page = 1; $page <= 10; $page++) {
            $endpoint = "search/issues?q=$query&sort=created&order=desc&per_page=100&page=$page";
            $lines = [];
            exec('gh api ' . escapeshellarg($endpoint), $lines, $exit);
            if ($exit !== 0) {
                throw new \RuntimeException("GitHub search failed on page $page");
            }
            $data = json_decode(implode("\n", $lines), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($data) || !is_array($data['items'] ?? null) || !is_int($data['total_count'] ?? null)) {
                throw new \UnexpectedValueException('Invalid search response');
            }
            $total = $data['total_count'];
            $partial = $partial || ($data['incomplete_results'] ?? true) !== false;
            foreach ($data['items'] as $item) {
                if (!is_array($item) || !is_int($item['id'] ?? null)) {
                    throw new \UnexpectedValueException('Invalid pull request ID');
                }
                $items[$item['id']] = PullRequest::fromSearch([
                    'repository_url' => $item['repository_url'] ?? null,
                    'state' => $item['state'] ?? null,
                    'pull_request' => $item['pull_request'] ?? null,
                ]);
            }
            if (count($data['items']) < 100 || count($items) >= $total) {
                break;
            }
        }

        return ['items' => array_values($items), 'total' => $total, 'partial' => $partial || count($items) !== $total];
    }
}
