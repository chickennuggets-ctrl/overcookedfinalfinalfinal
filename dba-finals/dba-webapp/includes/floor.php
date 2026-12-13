<?php
// Restaurant floor plan. Needs $tableMode ('pick' or 'view'), $freeIds, and $picked when picking.
$all = q('SELECT table_id, table_number, capacity FROM dining_table ORDER BY capacity, table_number', [], 'List every table for the floor plan.')->fetchAll();
$zones = [];
foreach ($all as $t) {
    $zones[(int) $t['capacity']][] = $t;
}
?>
<div class="room">
    <div class="buffet">🍛 🍤 Buffet station 🍲 🍰</div>
    <?php foreach ($zones as $cap => $group): $side = (int) ceil($cap / 2); ?>
    <section class="zone">
        <h3><?= $cap ?>-seater area</h3>
        <div class="zone-grid">
        <?php foreach ($group as $t): $free = in_array($t['table_id'], $freeIds); ?>
            <label class="tbl <?= $free ? '' : 'busy' ?> <?= $tableMode === 'pick' && $free ? 'pick' : '' ?>">
                <?php if ($tableMode === 'pick'): ?>
                <input type="radio" name="table_id" value="<?= (int) $t['table_id'] ?>" required <?= $free ? '' : 'disabled' ?> <?= $free && $picked === (int) $t['table_id'] ? 'checked' : '' ?>>
                <?php endif; ?>
                <span class="chairs"><?= str_repeat('<i></i>', $side) ?></span>
                <span class="top <?= $cap <= 4 ? 'round' : '' ?>" style="--w:<?= max(5, $side * 1.9) ?>rem"><?= h($t['table_number']) ?><small><?= $free ? 'Free' : 'Unavailable' ?></small></span>
                <span class="chairs"><?= str_repeat('<i></i>', $cap - $side) ?></span>
            </label>
        <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
    <div class="door">Entrance</div>
</div>
