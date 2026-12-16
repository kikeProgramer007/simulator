<?php
declare(strict_types=1);

// Mantener este archivo fuera del document root de Nginx/Apache.
const ADMIN_USERNAME = 'admin';
// Contraseña temporal del primer acceso. Sustitúyela tras desplegar.
const ADMIN_PASSWORD_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
const SIMULATOR_STORAGE = __DIR__ . '/storage';
const SIMULATOR_PUBLIC_URL = 'https://simulador.bitsys.com.bo/';

// Identidad de la práctica educativa. El logo debe estar en public/assets/img/.
const PRACTICE_NAME = 'Conecta';
const PRACTICE_LOGO = 'conecta.svg';
const PRACTICE_HEADING = 'Inicia sesión en ' . PRACTICE_NAME;
const PRACTICE_COLOR = '#0766d8';
const PRACTICE_TAB = 'Inicio de sesión simulado | ' . PRACTICE_NAME;
