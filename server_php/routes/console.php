<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sanctum:prune-expired')->daily();
Schedule::command('traffic:sync')->everyMinute();
