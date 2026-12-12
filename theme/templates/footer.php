<?php
$site       = get_site_settings();
$menu_pages = get_menu_pages();
?>
</main>
<footer>
<div class="wrap ft">
<a class="logo" href="/"><span class="logo-img"><img src="<?= ASSETS_URL ?>/images/logo.png" alt=""></span>БАЛКОНИКА</a>
<nav aria-label="Навигация в подвале">
<a href="/uslugi/">Услуги</a><a href="/prices/">Цены</a><a href="/gallery/">Галерея</a>
<?php foreach ($menu_pages as $p): ?>
<a href="/<?= e($p['slug']) ?>/"><?= e($p['title']) ?></a>
<?php endforeach; ?>
</nav>
<div class="hd-phones">
<a class="hd-phone" href="tel:<?= e($site['phone'] ?? '') ?>"><?= e($site['phone_display'] ?? '') ?> (A1)</a>
<a class="hd-phone" href="tel:<?= e($site['phone2'] ?? '') ?>"><?= e($site['phone2_display'] ?? '') ?> (МТС)</a>
</div>
</div>
<small>© 2026 balkonika.by · Отделка балконов и лоджий в Минске · <?= e($site['work_time'] ?? '') ?></small>
<div class="ft-bar hazard" aria-hidden="true"></div>
</footer>
<button class="fab" data-modal-open aria-label="Заказать обратный звонок">
<svg viewBox="0 0 120 120" aria-hidden="true">
<style>
@keyframes twirl-phone{
0%{}
30%{transform:rotate(-6deg) translateY(-1px)}
75%{transform:rotate(5deg) translateY(-1px)}
100%{transform:rotate(0deg) translateY(-1px)}
}
#lb_phone-head{transform-origin:50% 50%;animation:twirl-phone .5s alternate infinite linear}
</style>
<circle cx="60" cy="60" r="56" fill="#48b1f7"/>
<path d="M99.212,99.955L93.05,78.953l-30.678,2.443L33.993,59.006l16.478,56.162c3.098,0.531,6.278,0.824,9.53,0.824C75.273,115.992,89.111,109.871,99.212,99.955z" fill="#000" opacity=".07"/>
<g id="lb_phone-head">
<path d="M92.894,81.197c-.557,2.543-3.447,8.708-6.199,9.343c-2.33.539-4.754.812-7.219.812C66,91.332,51.311,83.297,41.109,70.346C32.158,58.959,28.537,46.07,31.213,34.99c.692-2.87,7.699-6.338,10.762-6.338c1.423,0,2.195.614,2.599,1.137c.424.559,7.855,11.889,8.277,12.622c1.619,2.793-1.176,4.661-2.867,5.797c-2.928,1.948-5.678,3.796-3.137,9.152c.037.08,2.809,5.994,7.293,10.234c4.313,4.566,10.185,7.303,10.243,7.34c1.369.637,2.541.965,3.545.965c2.25,0,3.426-1.584,4.982-4.01c1.135-1.771,2.311-3.582,4.43-3.582c.711,0,1.406.211,2.078.654c.117.076,11.938,7.785,12.494,8.209C92.953,77.961,93.279,79.311,92.894,81.197z" fill="#fff"/>
</g>
</svg>
<span class="fab-tip">Есть вопросы? Мы перезвоним Вам</span>
</button>
<div class="modal" id="modal">
<div class="modal-card">
<button class="modal-close" data-modal-close aria-label="Закрыть">×</button>
<h3>
<span class="modal-title-main">У Вас остались вопросы?</span>
<span class="modal-title-sub">Мы перезвоним вам</span>
</h3>
<form class="callback-form" action="/callback/" method="post">
<div class="modal-row">
<input class="in" name="phone" type="tel" value="+375 " required placeholder="29 123 45 67">
<div class="modal-col">
<button class="btn btn-dark" type="submit">Жду звонка!</button>
<p class="f-note">Звонок бесплатный</p>
</div>
</div>
<p class="form-status"></p>
</form>
</div>
</div>
<div class="modal" id="calcModal">
<div class="modal-card">
<button class="modal-close" data-calc-close aria-label="Закрыть">×</button>
<h3>
<span class="modal-title-main">Отправьте нам этот расчёт</span>
<span class="modal-title-sub">мы перезвоним</span>
</h3>
<div class="calc-summary" id="calcSummary"></div>
<form class="callback-form" action="/callback/" method="post">
<input type="hidden" name="comment" id="calcComment" value="">
<div class="calc-field">
<label for="calcName">Ваше имя</label>
<input class="in" id="calcName" name="name" type="text" autocomplete="name" placeholder="Как к вам обращаться">
</div>
<div class="calc-field">
<label for="calcPhone">Ваш номер для связи</label>
<input class="in" id="calcPhone" name="phone" type="tel" value="+375 " required placeholder="29 123 45 67">
</div>
<button class="btn btn-dark" type="submit">Отправить</button>
<p class="f-note">Отправка бесплатна</p>
<p class="form-status"></p>
</form>
</div>
</div>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
</body>
</html>