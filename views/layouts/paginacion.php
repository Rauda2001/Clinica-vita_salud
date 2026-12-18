<?php

if (!function_exists('renderPaginacionVitaSalud')) {
    function renderPaginacionVitaSalud(array $config) {
        $pagina = max(1, (int)($config['pagina'] ?? 1));
        $totalPaginas = max(1, (int)($config['total_paginas'] ?? 1));
        $porPagina = (int)($config['por_pagina'] ?? 100);
        $totalRegistros = max(0, (int)($config['total_registros'] ?? 0));
        $desde = $totalRegistros === 0 ? 0 : (($pagina - 1) * $porPagina) + 1;
        $hasta = min($pagina * $porPagina, $totalRegistros);
        $etiqueta = $config['etiqueta'] ?? 'registros';
        $accion = $config['accion'] ?? 'listar_pacientes';

        $parametrosBase = $_GET;
        unset($parametrosBase['pagina']);
        $parametrosBase['action'] = $accion;

        $crearUrl = static function ($numeroPagina) use ($parametrosBase, $porPagina) {
            $parametros = $parametrosBase;
            $parametros['pagina'] = $numeroPagina;
            $parametros['por_pagina'] = $porPagina;
            return 'index.php?' . http_build_query($parametros, '', '&', PHP_QUERY_RFC3986);
        };

        $paginasVisibles = [];
        if ($totalPaginas <= 7) {
            for ($numero = 1; $numero <= $totalPaginas; $numero++) {
                $paginasVisibles[] = $numero;
            }
        } else {
            $candidatos = array_merge([1, $pagina - 2, $pagina - 1, $pagina, $pagina + 1, $pagina + 2, $totalPaginas]);
            foreach ($candidatos as $numero) {
                if ($numero >= 1 && $numero <= $totalPaginas) {
                    $paginasVisibles[$numero] = $numero;
                }
            }
            ksort($paginasVisibles);
            $paginasVisibles = array_values($paginasVisibles);
        }

        echo '<div class="card-footer bg-white pagination-footer">';
        echo '<div class="d-flex flex-wrap justify-content-between align-items-center gap-3">';
        echo '<div class="d-flex flex-wrap align-items-center gap-2">';
        echo '<small class="text-muted pagination-summary">Mostrando ' . number_format($desde, 0, '.', ',') . ' - ' .
             number_format($hasta, 0, '.', ',') . ' de ' . number_format($totalRegistros, 0, '.', ',') . ' ' .
             htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') . '</small>';
        echo '<form method="GET" class="d-flex align-items-center gap-1 pagination-size-form">';
        echo '<input type="hidden" name="pagina" value="1">';
        foreach ($parametrosBase as $clave => $valor) {
            if ($clave === 'pagina' || $clave === 'por_pagina') {
                continue;
            }
            if (is_array($valor)) {
                foreach ($valor as $item) {
                    echo '<input type="hidden" name="' . htmlspecialchars((string)$clave, ENT_QUOTES, 'UTF-8') . '[]" value="' .
                         htmlspecialchars((string)$item, ENT_QUOTES, 'UTF-8') . '">';
                }
            } else {
                echo '<input type="hidden" name="' . htmlspecialchars((string)$clave, ENT_QUOTES, 'UTF-8') . '" value="' .
                     htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') . '">';
            }
        }
        echo '<label for="por_pagina_' . htmlspecialchars($accion, ENT_QUOTES, 'UTF-8') . '" class="visually-hidden">Registros por pagina</label>';
        echo '<select id="por_pagina_' . htmlspecialchars($accion, ENT_QUOTES, 'UTF-8') . '" name="por_pagina" class="form-select form-select-sm pagination-size-select" onchange="this.form.submit()">';
        foreach ([25, 50, 100, 200] as $opcion) {
            echo '<option value="' . $opcion . '"' . ($porPagina === $opcion ? ' selected' : '') . '>' . $opcion . '</option>';
        }
        echo '</select>';
        echo '<small class="text-muted text-nowrap">por página</small>';
        echo '</form>';
        echo '</div>';

        echo '<nav aria-label="Navegación de resultados"><ul class="pagination pagination-sm mb-0 flex-nowrap">';
        echo '<li class="page-item' . ($pagina === 1 ? ' disabled' : '') . '">';
        if ($pagina === 1) {
            echo '<span class="page-link">« Anterior</span>';
        } else {
            echo '<a class="page-link" href="' . htmlspecialchars($crearUrl($pagina - 1), ENT_QUOTES, 'UTF-8') . '">« Anterior</a>';
        }
        echo '</li>';

        $anterior = null;
        foreach ($paginasVisibles as $numero) {
            if ($anterior !== null && $numero > $anterior + 1) {
                echo '<li class="page-item disabled pagination-ellipsis" aria-hidden="true"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item' . ($numero === $pagina ? ' active' : '') . '"' .
                 ($numero === $pagina ? ' aria-current="page"' : '') . '>';
            echo '<a class="page-link" href="' . htmlspecialchars($crearUrl($numero), ENT_QUOTES, 'UTF-8') . '">' . $numero . '</a>';
            echo '</li>';
            $anterior = $numero;
        }

        echo '<li class="page-item' . ($pagina === $totalPaginas ? ' disabled' : '') . '">';
        if ($pagina === $totalPaginas) {
            echo '<span class="page-link">Siguiente »</span>';
        } else {
            echo '<a class="page-link" href="' . htmlspecialchars($crearUrl($pagina + 1), ENT_QUOTES, 'UTF-8') . '">Siguiente »</a>';
        }
        echo '</li>';
        echo '</ul></nav>';
        echo '</div></div>';
    }
}
