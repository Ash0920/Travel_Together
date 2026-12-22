<?php
// Include before any output on pages that need to know who is logged in.
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
