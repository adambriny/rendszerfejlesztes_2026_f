<?php
require_once __DIR__ . '/kozos/fuggvenyek.php';

$_SESSION = [];
session_destroy();
session_start();
uzenet_beallit('tajekoztato', 'Sikeresen kijelentkeztél.');
atiranyit('index.php');
