<?php
// Evita declarar dos veces la misma función
if (!function_exists('base_url')) {
    function base_url(): string {
        // Intento robusto: calcular la ruta web relativa del directorio raíz del proyecto
        // comparando la ruta del proyecto (filesystem) con DOCUMENT_ROOT.
        // Esto devuelve algo como '/protecto25_full' o '' si está en la raíz.
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
        $projRoot = realpath(__DIR__ . '/..') ?: '';
        // Normalizar separadores
        $docRoot = str_replace('\\', '/', $docRoot);
        $projRoot = str_replace('\\', '/', $projRoot);

        if ($docRoot !== '' && $projRoot !== '' && strpos($projRoot, $docRoot) === 0) {
            $base = substr($projRoot, strlen($docRoot));
            $base = '/' . trim($base, '/');
            return $base === '/' ? '' : $base;
        }

        // Fallback al método anterior (menos fiable si estamos en subcarpetas)
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        return ($base === '/' || $base === '.') ? '' : $base;
    }
}

// Helper para construir URLs robustas desde cualquier entorno (root o subcarpeta)
if (!function_exists('url')) {
    function url(string $path = ''): string {
        // Normaliza el path entrante
        $path = ltrim($path, '/');
        $base = base_url(); // puede ser '' o '/mi_subcarpeta'
        if ($base === '') {
            // cuando la app está en la raíz del servidor, devolvemos ruta ABSOLUTA
            // para evitar enlaces relativos (p. ej. 'dashboard.php' desde /plazas/)
            return $path === '' ? '/' : '/' . $path;
        }
        return $base . '/' . $path;
    }
}
