<?php

use Illuminate\Support\Facades\Schedule;

// A failed job still holds the (encrypted) mail it was processing. Do not keep it.
Schedule::command('queue:prune-failed --hours=24')->daily();
