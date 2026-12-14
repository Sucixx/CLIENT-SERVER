<?php

function province_silhouette_svg($feature, $provinceName)
{
    if (!is_array($feature)
        || !isset($feature['geometry']['type'], $feature['geometry']['coordinates'])) {
        return null;
    }

    $geometry = $feature['geometry'];
    if ($geometry['type'] === 'Polygon') {
        $polygons = [$geometry['coordinates']];
    } elseif ($geometry['type'] === 'MultiPolygon') {
        $polygons = $geometry['coordinates'];
    } else {
        return null;
    }

    $positions = [];
    foreach ($polygons as $polygon) {
        if (!is_array($polygon)) {
            continue;
        }
        foreach ($polygon as $ring) {
            if (!is_array($ring)) {
                continue;
            }
            foreach ($ring as $position) {
                if (is_array($position)
                    && isset($position[0], $position[1])
                    && is_numeric($position[0])
                    && is_numeric($position[1])) {
                    $positions[] = [(float) $position[0], (float) $position[1]];
                }
            }
        }
    }

    if (!$positions) {
        return null;
    }

    $bounds = [
        'min_x' => min(array_column($positions, 0)),
        'max_x' => max(array_column($positions, 0)),
        'min_y' => min(array_column($positions, 1)),
        'max_y' => max(array_column($positions, 1)),
    ];
    $rangeX = $bounds['max_x'] - $bounds['min_x'];
    $rangeY = $bounds['max_y'] - $bounds['min_y'];
    if ($rangeX <= 0 || $rangeY <= 0) {
        return null;
    }

    $viewWidth = 320;
    $viewHeight = 220;
    $padding = 12;
    $scale = min(
        ($viewWidth - 2 * $padding) / $rangeX,
        ($viewHeight - 2 * $padding) / $rangeY
    );
    $offsetX = ($viewWidth - $rangeX * $scale) / 2;
    $offsetY = ($viewHeight - $rangeY * $scale) / 2;
    $pathParts = [];

    foreach ($polygons as $polygon) {
        if (!is_array($polygon)) {
            continue;
        }
        foreach ($polygon as $ring) {
            if (!is_array($ring)) {
                continue;
            }
            $commands = [];
            foreach ($ring as $position) {
                if (!is_array($position)
                    || !isset($position[0], $position[1])
                    || !is_numeric($position[0])
                    || !is_numeric($position[1])) {
                    continue;
                }

                $x = ((float) $position[0] - $bounds['min_x']) * $scale + $offsetX;
                $y = ($bounds['max_y'] - (float) $position[1]) * $scale + $offsetY;
                $commands[] = ($commands ? 'L' : 'M')
                    . number_format($x, 2, '.', '') . ' '
                    . number_format($y, 2, '.', '');
            }
            if (count($commands) >= 3) {
                $pathParts[] = implode(' ', $commands) . ' Z';
            }
        }
    }

    if (!$pathParts) {
        return null;
    }

    return '<svg class="province-identity-silhouette" xmlns="http://www.w3.org/2000/svg"'
        . ' viewBox="0 0 ' . $viewWidth . ' ' . $viewHeight . '" role="img"'
        . ' aria-label="' . htmlspecialchars('Siluet Provinsi ' . $provinceName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
        . '<path d="' . htmlspecialchars(implode(' ', $pathParts), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" fill-rule="evenodd"/>'
        . '</svg>';
}
