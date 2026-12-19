<?php

use App\Alerts\MissedReplies;
use App\Mail\OperatorMail;
use Illuminate\Support\Facades\Schedule;

// A failed job still holds the (encrypted) mail it was processing. /privatliv promises it is
// gone within a day, so it is removed after 12 hours, checked every hour.
Schedule::command('queue:prune-failed --hours='.MissedReplies::KEPT_HOURS)->hourly();

// Nobody reads the log on their own, so the operator is mailed: within the hour when citizens
// did not get an answer, and each morning when the service was used the day before.
Schedule::command('erdetspam:report-missed')->hourly();
Schedule::command('erdetspam:report-checks')->dailyAt('07:00')->timezone(OperatorMail::TIMEZONE);
