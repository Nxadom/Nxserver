<?php
/**
 * phpMyAdmin configuration for Nxserver
 */

declare(strict_types=1);

// Blowfish secret for cookie encryption
$cfg['blowfish_secret'] = 'a8f2d5e7b9c1f3a2d8e4f6b0c2d4e8f0';

// First server
$i = 0;
$i++;
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['host'] = 'localhost';
$cfg['Servers'][$i]['port'] = '';
$cfg['Servers'][$i]['compress'] = false;
$cfg['Servers'][$i]['AllowNoPassword'] = true;

// Additional settings for better compatibility
$cfg['TempDir'] = __DIR__ . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR;
$cfg['UploadDir'] = __DIR__ . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR;
$cfg['SaveDir'] = __DIR__ . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR;
$cfg['DefaultLang'] = 'en';

