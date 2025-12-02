<?php
const DATA_FILE = __DIR__ . '/data/readings.json';
const THRESHOLD = 7.4; // процент, выше которого подсвечиваем

// Загрузка данных
$raw = @file_get_contents(DATA_FILE);

if ($raw === false) {
    die("Не удалось прочитать файл данных: " . DATA_FILE);
}

$data = json_decode($raw, true);

if (!is_array($data)) {
    die("Неверный формат данных в " . DATA_FILE);
}

// Индексируем по номеру дня для удобства поиска предыдущего дня
$byDay = [];
foreach ($data as $row) {
    $byDay[(int)$row['day']] = [
        'v1' => isset($row['v1']) ? $row['v1'] : null,
        'v2' => isset($row['v2']) ? $row['v2'] : null
    ];
}

// Сортируем дни по убыванию (чтобы в таблице шли 11..1)
$days = array_keys($byDay);
rsort($days, SORT_NUMERIC);

// Подготовка строк таблицы: для каждого дня рассчитываем погрешность
$rows = [];
foreach ($days as $day) {
    $current = $byDay[$day];
    $prevDay = $day - 1;
    $percent = null;
    $status = ''; // '', 'missing', 'divide_by_zero', 'ok'
    $deltaV1 = null;
    $deltaV2 = null;

    // Проверяем, есть ли предыдущий день в данных
    if (!isset($byDay[$prevDay])) {
        // нет предыдущего дня — данные отсутствуют для вычисления Δ
        $status = 'missing';
    } else {
        $prev = $byDay[$prevDay];
        // Проверяем, что все 4 значения существуют (v1 текущего/предыдущего, v2 текущего/предыдущего)
        if ($current['v1'] === null || $current['v2'] === null || $prev['v1'] === null || $prev['v2'] === null) {
            $status = 'missing';
        } else {
            // Вычисляем приращения:
            // ΔV1 = V1_current - V1_previous
            // ΔV2 = V2_current - V2_previous
            $deltaV1 = $current['v1'] - $prev['v1'];
            $deltaV2 = $current['v2'] - $prev['v2'];

            // Защита от деления на ноль (если ΔV1 == 0)
            if ($deltaV1 == 0.0) {
                $status = 'divide_by_zero';
            } else {
                // Формула: ((ΔV1 - ΔV2) / ΔV1) * 100%
                $rawPercent = (($deltaV1 - $deltaV2) / $deltaV1) * 100.0;
                // Округлим до 2 знаков для отображения
                $percent = round($rawPercent, 2);
                $status = 'ok';
            }
        }
    }

    // Определим, нужно ли подсвечивать: по условию — значения с погрешностью больше 7.4 окрашиваются.
    $highlight = false;
    if ($status === 'ok' && is_numeric($percent)) {
        if (abs($percent) > THRESHOLD) {
            $highlight = true;
        }
    }

    $rows[] = [
        'day' => $day,
        'v1' => $current['v1'],
        'v2' => $current['v2'],
        'deltaV1' => $deltaV1,
        'deltaV2' => $deltaV2,
        'percent' => $percent,
        'status' => $status,
        'highlight' => $highlight
    ];
}

// Передаём в шаблон (templates/table.php)
// templates не должны содержать бизнес-логику — только рендеринг подготовленного массива $rows
require __DIR__ . '/templates/header.php';
require __DIR__ . '/templates/table.php';
require __DIR__ . '/templates/footer.php';
