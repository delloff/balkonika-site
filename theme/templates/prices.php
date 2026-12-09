<?php $other = $pdo->query("SELECT * FROM price_other WHERE published = 1 ORDER BY `order`, id")->fetchAll(); ?>
<section class="page">
  <div class="wrap">
    <span class="kick">Цены</span>
    <h1>Прайс-лист <em>без скрытых доплат</em></h1>
    <p class="sub">Двигайте ползунок — цены пересчитаются под вашу длину балкона или лоджии.</p>
    
    <div class="price-len">
      <p class="calc-lbl">Длина по фасаду<span class="len-out" id="priceLenOut">3,0 м</span></p>
      <input type="range" id="priceLen" min="2" max="7" step="0.1" value="3" aria-label="Длина балкона в метрах">
    </div>
    
    <div class="price-grid">
      <div class="est">
        <span class="stamp">Балкон</span>
        <div class="prow head"><span>Вид работ и остекления</span><span class="v">Цена</span></div>
        <?php foreach ($balcon as $row): ?>
        <div class="prow">
          <span><?= e($row['name']) ?></span>
          <span class="v dyn" data-base="<?= (int)$row['price_base'] ?>" data-perm="<?= (int)$row['price_per_m'] ?>">от <?= (int)$row['price_base'] ?> BYN</span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="est">
        <span class="stamp">Лоджия</span>
        <div class="prow head"><span>Вид работ и остекления</span><span class="v">Цена</span></div>
        <?php foreach ($loggia as $row): ?>
        <div class="prow">
          <span><?= e($row['name']) ?></span>
          <span class="v dyn" data-base="<?= (int)$row['price_base'] ?>" data-perm="<?= (int)$row['price_per_m'] ?>">от <?= (int)$row['price_base'] ?> BYN</span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div class="price-grid">
      <div class="est">
        <span class="stamp">Доп. работы</span>
        <div class="prow head"><span>Наименование</span><span class="v">Цена</span></div>
        <?php foreach ($extras as $row): ?>
        <div class="prow">
          <span><?= e($row['name']) ?></span>
          <span class="v">от <?= (int)$row['price_unit'] ?> BYN</span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if ($other): ?>
      <div class="est">
        <span class="stamp">Прочее</span>
        <div class="prow head"><span>Наименование</span><span class="v">Цена</span></div>
        <?php foreach ($other as $row): ?>
        <div class="prow">
          <span><?= e($row['name']) ?></span>
          <span class="v">от <?= (int)$row['price'] ?> <?= e($row['unit']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    
    <p class="est-note">* Цены предварительные и зависят от материалов. Точная смета — после бесплатного замера.</p>
  </div>
</section>

<?php if (!empty($sys_page['content'])): ?>
<section class="sys-content wrap">
  <?= $sys_page['content'] ?>
</section>
<?php endif; ?>