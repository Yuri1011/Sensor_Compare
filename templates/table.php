<table class="main-table" border="0" cellspacing="0" cellpadding="6">
    <thead>
        <tr>
            <th>День</th>
            <th>V1</th>
            <th>V2</th>
            <th>% (погрешность)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr class="<?php echo $r['highlight'] ? 'highlight' : ''; ?>">
                <td><?php echo htmlspecialchars($r['day']); ?></td>
                <td>
                    <?php
                    echo $r['v1'] === null ? '<span class="muted">данные отсутствуют</span>' : number_format($r['v1'], 2, '.', ' ');
                    ?>
                </td>
                <td>
                    <?php
                    echo $r['v2'] === null ? '<span class="muted">данные отсутствуют</span>' : number_format($r['v2'], 2, '.', ' ');
                    ?>
                </td>
                <td>
                    <?php
                    if ($r['status'] === 'ok') {
                        echo htmlspecialchars(number_format($r['percent'], 2, '.', ' ')) . ' %';
                    } elseif ($r['status'] === 'divide_by_zero') {
                        echo '<span class="muted">нет прироста V1</span>';
                    } else {
                        echo '<span class="muted">данные отсутствуют</span>';
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<hr>
<div class="explain">
    <h3>Пояснения (пример расчёта для одного дня)</h3>
    <p>Возьмём, например, день 11:</p>
    <ul>
        <li>V1 текущего дня = 340347.60, V1 предыдущего дня (10) = 340320.70 => разность V1(11) и V1(10) или VV1 = 340347.60 − 340320.70 = 26.90</li>
        <li>V2 текущего дня = 320810.60, V2 предыдущего дня (10) = 320785.70 => разность V2(11) и V2(10) или VV2 = 320810.60 − 320785.70 = 24.90</li>
        <li>По формуле: ((VV1 − VV2) / VV1) × 100% = ((26.90 − 24.90) / 26.90) × 100% = (2.00 / 26.90) × 100% ≈ 7.43%</li>
    </ul>
    <p>Если VV1 = 0 (нет приращения у первого датчика), деление невозможно - выводим "нет прироста V1". Если для текущего или предыдущего дня отсутствует одно из значений V1 или V2 - выводим "данные отсутствуют".</p>
</div>