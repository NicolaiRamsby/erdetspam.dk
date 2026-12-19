<?php

use Illuminate\Support\Facades\Schedule;

// A failed job still holds the (encrypted) mail it was processing. /privatliv promises it is
// gone within a day, so it is removed after 12 hours, checked every hour.
Schedule::command('queue:prune-failed --hours=12')->hourly();
