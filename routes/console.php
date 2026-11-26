<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sgi:recordatorios')->dailyAt('08:00');
