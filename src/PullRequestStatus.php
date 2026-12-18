<?php

declare(strict_types=1);

namespace Tracker;

enum PullRequestStatus: string
{
    case Merged = 'merged';
    case Open = 'open';
    case Closed = 'closed';
}
