<?php

namespace Modules\Core\Facades\Services;

use Carbon\Carbon;
use Modules\Core\Traits\Cacheable;

class ParseTimeService
{
    use Cacheable;

    protected ?string $timeZone = null;
    protected string $dateFormat;

    public function __construct()
    {
        $this->dateFormat = config("core.date_format", "Y-m-d H:i:s A");
        $this->setTimeZone();
    }

    public function setTimeZone(?string $timeZone = null): void
    {
        $this->timeZone = $timeZone ?? config("app.timezone", "UTC");
    }

    public function parse(string $time, ?string $timeZone = null): string
    {
        return Carbon::parse($time)
            ->timezone($timeZone ?? $this->timeZone)
            ->format($this->dateFormat);
    }

    public function diffForHumans(string $time, ?string $timeZone = null): string
    {
        return Carbon::parse($time)
            ->timezone($timeZone ?? $this->timeZone)
            ->diffForHumans();
    }
}