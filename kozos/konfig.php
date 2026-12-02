<?php
const ADATBAZIS_HOST         = 'localhost';
const ADATBAZIS_NEV          = 'kisallatmenhely';
const ADATBAZIS_FELHASZNALO  = 'root';
const ADATBAZIS_JELSZO       = '';

$gyoker = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$mappa  = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
define('ALAP_URL', ($gyoker !== '' && strpos($mappa, $gyoker) === 0) ? substr($mappa, strlen($gyoker)) : '/kisallatmenhely');

const FELTOLTES_MAPPA = __DIR__ . '/../feltoltesek/';
