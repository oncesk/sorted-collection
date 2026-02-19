<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Support;

enum OnDuplicate
{
    case Ignore;
    case Throw;
}
