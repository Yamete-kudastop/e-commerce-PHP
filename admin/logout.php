<?php
require_once __DIR__ . '/../bootstrap.php';
logout_user();
flash_set('success', 'Logged out.');
redirect('../public/index.php');
