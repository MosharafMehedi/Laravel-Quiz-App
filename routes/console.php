<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('import:run')->dailyAt('02:00');
