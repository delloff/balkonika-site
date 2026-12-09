<?php
// 404 — страница не найдена
?>
<section class="error-404">
  <div class="error-404-inner wrap">

    <div class="error-404-code">
      <span class="stripe">4</span><span class="stripe">0</span><span class="stripe">4</span>
    </div>

    <h1>Страница не найдена</h1>
    <p class="error-404-sub">Возможно, она была удалена, перемещена, или вы перешли по устаревшей ссылке.</p>

    <a href="/" class="btn-primary error-404-home">← На главную</a>

    <div class="error-404-links">
      <div class="error-404-col">
        <h3>Популярные разделы</h3>
        <ul>
          <li><a href="/uslugi/">Все услуги</a></li>
          <li><a href="/prices/">Цены</a></li>
          <li><a href="/gallery/">Галерея работ</a></li>
          <li><a href="/#calc">Калькулятор</a></li>
        </ul>
      </div>
      <div class="error-404-col">
        <h3>Связаться с нами</h3>
        <ul>
          <li><a href="tel:<?= e($site['phone'] ?? '') ?>"><?= e($site['phone_display'] ?? '') ?></a></li>
          <li><a href="tel:<?= e($site['phone2'] ?? '') ?>"><?= e($site['phone2_display'] ?? '') ?></a></li>
          <li><a href="/kontakty/">Контакты</a></li>
        </ul>
      </div>
    </div>

  </div>
</section>