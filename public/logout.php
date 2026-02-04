<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::logout();

session()->flash('success', 'You have been logged out');
redirect('/login');
