<?php

declare(strict_types=1);

namespace Tracker;

final class ContributionService
{
    /**
     * @param list<PullRequest> $items
     * @return array<string, array{merged: int, open: int, closed: int}>
     */
    public function group(array $items): array
    {
        $rows = [];
        foreach ($items as $item) {
            $rows[$item->repository] ??= ['merged' => 0, 'open' => 0, 'closed' => 0];
            $rows[$item->repository][$item->status->value]++;
        }
        ksort($rows, SORT_NATURAL | SORT_FLAG_CASE);

        return $rows;
    }
}
