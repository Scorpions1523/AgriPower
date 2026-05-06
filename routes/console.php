<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Auto-generate bills on the 1st of every month at 8:00 AM
Schedule::command('bills:generate')->monthlyOn(1, '08:00');
