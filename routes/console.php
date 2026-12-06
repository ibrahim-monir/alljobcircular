<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('jobs:process-lifecycle')->everyMinute();
Schedule::command('jobs:send-deadline-reminders')->dailyAt('09:00');
