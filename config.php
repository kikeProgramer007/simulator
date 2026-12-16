<?php
declare(strict_types=1);

// Mantener este archivo fuera del document root de Nginx/Apache.
const ADMIN_USERNAME = 'admin';
// Contraseña temporal del primer acceso. Sustitúyela tras desplegar.
const ADMIN_PASSWORD_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
const SIMULATOR_STORAGE = __DIR__ . '/storage';
const SIMULATOR_PUBLIC_URL = 'https://simulador.bitsys.com.bo/';
