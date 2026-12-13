<!-- HERO -->
<section class="hero">
  <div class="gridbg" aria-hidden="true"></div>
  <div class="glow" aria-hidden="true"></div>
  <div class="glow2" aria-hidden="true"></div>
  <div class="wrap">
    <div class="hero-grid">
      <div class="rv">
        <p class="eyebrow">Минск и область · работаем с <b class="yr">2012</b> года</p>
        <h1>Отделка балконов под ключ <em>за 3–5 дней</em></h1>
        <p class="lead">Отделка балконов и лоджий под ключ: утепление, остекление ПВХ, обшивка вагонкой или пластиком. Фиксированная цена в договоре — <b>от 1 800 BYN</b>.</p>
        <div class="hero-cta">
          <a class="btn" href="#contacts">Заказать расчёт</a>
          <a class="btn ghost" href="#calc">Посчитать цену</a>
        </div>
        <ul class="hero-points">
          <li><span class="ck">✓</span>Утепление контура уже включено в стоимость отделки</li>
          <li><span class="ck">✓</span>Монтаж за 3–5 дней, вывоз мусора и уборка — на нас</li>
          <li><span class="ck">✓</span>Договор, гарантия 2 года, оплата по этапам</li>
        </ul>
      </div>
      <!-- Слайдер До/После -->
      <div class="hero-visual rv" style="--d:.15s">
        <div class="ba-frame">
          <div class="ba" id="ba" aria-label="Сравнение: балкон до и после отделки">
            <?php if ($before_after): ?>
              <img src="<?= UPLOADS_URL ?>/before_after/<?= e($before_after['after_img']) ?>" alt="Балкон после отделки">
              <div class="ba-before"><img src="<?= UPLOADS_URL ?>/before_after/<?= e($before_after['before_img']) ?>" alt="Балкон до отделки"></div>
            <?php else: ?>
              <img src="<?= ASSETS_URL ?>/images/demo/after.jpg" alt="Балкон после отделки">
              <div class="ba-before"><img src="<?= ASSETS_URL ?>/images/demo/before.jpg" alt="Балкон до отделки"></div>
            <?php endif; ?>
            <span class="ba-chip do">До</span>
            <span class="ba-chip after">После</span>
            <div class="ba-handle" id="baHandle" tabindex="0" role="slider" aria-label="Ползунок сравнения" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
              <div class="ba-grip" aria-hidden="true">◂▸</div>
            </div>
          </div>
          <p class="ba-cap">← Потяните ползунок, чтобы сравнить →</p>
        </div>
      </div>
    </div>
    <div class="stats">
      <div class="stat rv"><b>14 <i>лет</i></b><span>на рынке Минска</span></div>
      <div class="stat rv"><b>1200<i> +</i></b><span>балконов сдано</span></div>
      <div class="stat rv"><b>2 <i>года</i></b><span>гарантии по договору</span></div>
      <div class="stat rv"><b>5 <i>дней</i></b><span>максимум на монтаж</span></div>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker" aria-hidden="true">
<div class="tk-track">
<div class="tk"><span>Отделка вагонкой</span><i>✦</i><span>Остекление ПВХ</span><i>✦</i><span>Утепление контура</span><i>✦</i><span>Тёплый пол</span><i>✦</i><span>Шкафы и полки</span><i>✦</i><span>Обшивка пластиком</span><i>✦</i><span>Электрика под ключ</span><i>✦</i></div>
<div class="tk"><span>Отделка вагонкой</span><i>✦</i><span>Остекление ПВХ</span><i>✦</i><span>Утепление контура</span><i>✦</i><span>Тёплый пол</span><i>✦</i><span>Шкафы и полки</span><i>✦</i><span>Обшивка пластиком</span><i>✦</i><span>Электрика под ключ</span><i>✦</i></div>
<div class="tk"><span>Отделка вагонкой</span><i>✦</i><span>Остекление ПВХ</span><i>✦</i><span>Утепление контура</span><i>✦</i><span>Тёплый пол</span><i>✦</i><span>Шкафы и полки</span><i>✦</i><span>Обшивка пластиком</span><i>✦</i><span>Электрика под ключ</span><i>✦</i></div>
<div class="tk"><span>Отделка вагонкой</span><i>✦</i><span>Остекление ПВХ</span><i>✦</i><span>Утепление контура</span><i>✦</i><span>Тёплый пол</span><i>✦</i><span>Шкафы и полки</span><i>✦</i><span>Обшивка пластиком</span><i>✦</i><span>Электрика под ключ</span><i>✦</i></div>
</div>
</div>

<!-- SERVICES -->
<section id="services">
<div class="wrap">
<div class="shead rv">
<span class="kick">Услуги</span>
<h2>Что мы делаем <em>под ключ</em></h2>
<p>От демонтажа старой обшивки до финальной уборки. Все работы — своя бригада, без субподряда.</p>
</div>
<div class="svc-grid">
<?php foreach ($services as $s): ?>
<?php $bp = price_for_service_title($s['title']); ?>
<a class="svc-card rv" href="/<?= e($s['category_slug']) ?>/<?= e($s['slug']) ?>/">
<span class="svc-photo">
<img src="<?= $s['image'] ? UPLOADS_URL . '/services/' . e($s['image']) : ASSETS_URL . '/images/services/' . e($s['slug']) . '.jpg' ?>" alt="<?= e($s['title']) ?>" loading="lazy" decoding="async">
<span class="svc-num"><?= sprintf('%02d', $s['order'] ?: 1) ?></span>
<?php if ($bp): ?>
<span class="svc-price">от <?= number_format($bp['amount'], 0, ',', ' ') ?> <?= e($bp['unit']) ?></span>
<?php endif; ?>
</span>
<span class="svc-body">
<h3><?= e($s['title']) ?></h3>
<p><?= e($s['short']) ?></p>
<span class="svc-more">Подробнее <i>→</i></span>
</span>
</a>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- CALCULATOR -->
<section id="calc">
  <div class="wrap">
    <div class="shead rv">
      <span class="kick">Калькулятор</span>
      <h2>Посчитайте свой балкон <em>за 20 секунд</em></h2>
      <p>Двигайте ползунок и отмечайте опции — цена пересчитается мгновенно.</p>
    </div>
    <div class="calc">
      <div class="calc-card rv">
        <div class="calc-top">
          <div class="calc-col">
            <p class="calc-lbl">Тип объекта</p>
            <div class="seg" role="radiogroup" aria-label="Тип объекта">
              <label><input type="radio" name="ctype" value="balcon" checked><span>Балкон</span></label>
              <label><input type="radio" name="ctype" value="loggia"><span>Лоджия</span></label>
            </div>
          </div>
          <div class="calc-col calc-grow">
            <p class="calc-lbl">Длина по фасаду<span class="len-out" id="lenOut">3,0 м</span></p>
            <input type="range" id="len" min="2" max="7" step="0.1" value="3" aria-label="Длина балкона в метрах">
          </div>
        </div>
        <p class="calc-lbl">Вид работ</p>
        <div class="opts" id="works"></div>
        <p class="calc-lbl">Вид остекления</p>
        <div class="opts" id="glaz"></div>
        <p class="calc-lbl">Дополнительно</p>
        <div class="opts" id="opts"></div>
      </div>
      <div class="calc-res rv" style="--d:.15s">
        <div class="box">
          <span class="stamp">Цена зафиксирована*</span>
          <p class="cap">Предварительная стоимость</p>
          <p class="calc-num" id="calcRes" aria-live="polite">≈ 0 BYN</p>
          <div class="est est-mini">
            <div class="prow head"><span>Вид работ</span><span class="v" id="estHead">Балкон · 3,0 м</span></div>
            <div class="prow"><span id="estWork">Отделка: стены, потолок, пол, откосы</span><span class="v" id="estBase">0</span></div>
            <div class="prow"><span>Утепление контура (пеноплекс + пенофол)</span><span class="inc">вкл.</span></div>
            <div id="estOpts"></div>
            <div class="prow total"><span>Стоимость за всё</span><span class="v" id="estTotal">от 0 BYN</span></div>
          </div>
          <small>* Окончательное фиксирование цены и точная смета после бесплатного замера.</small>
          <button class="btn" id="calcFix" type="button">Зафиксировать эту цену</button>
        </div>
      </div>
    </div>
  </div>
  <script id="calc-data" type="application/json"><?= json_encode($calc_data, JSON_UNESCAPED_UNICODE) ?></script>
</section>

<!-- SEO: цена и сроки -->
<?php $hb = render_page_blocks($pdo, 'home'); if ($hb !== ''): ?>
<section id="price-factors">
  <div class="wrap"><?= $hb ?></div>
</section>
<?php endif; ?>

<!-- STEPS -->
<section id="steps">
  <div class="wrap">
    <div class="shead rv">
      <span class="kick">Как работаем</span>
      <h2>От звонка до готового балкона — <em>4 шага</em></h2>
    </div>
    <ol class="steps">
      <li class="rv"><span class="step-n">1</span><h3>Заявка</h3><p>Позвоните или оставьте заявку — проконсультируем по материалам и ценам за 15 минут.</p></li>
      <li class="rv" style="--d:.1s"><span class="step-n">2</span><h3>Замер</h3><p>Бесплатный выезд замерщика в удобное время, в день обращения по Минску.</p></li>
      <li class="rv" style="--d:.2s"><span class="step-n">3</span><h3>Договор</h3><p>Фиксируем смету и сроки в договоре. Гарантия 2 года, оплата по этапам.</p></li>
      <li class="rv" style="--d:.3s"><span class="step-n">4</span><h3>Монтаж</h3><p>Бригада работает 3–5 дней. В конце — вывоз мусора и уборка балкона.</p></li>
    </ol>
  </div>
</section>

<!-- SEO: направления отделки -->
<section id="directions">
  <div class="wrap">
    <div class="shead rv">
      <span class="kick">Направления</span>
      <h2>Отделка, которую мы <em>делаем</em></h2>
    </div>
    <p class="seo-lead rv">Ремонт и отделка балконов, лоджий в Минске. Профессиональная отделка балкона, ремонт лоджии под ключ — это главное направление нашей компании. Мы готовы предложить вам качественное остекление балконов алюминиевым профилем или пластиковыми окнами ПВХ. Это обеспечит балкон дополнительным теплом, защитой от шума и пыли. Если вы хотите, чтобы в квартире стало теплее, вам подойдёт утепление балконов и лоджий. Благодаря новым технологиям и разнообразию отделочных материалов, обшивка балкона добавит им современный и красивый вид.</p>
    <div class="seo-cols">
      <div class="seo-col rv">
        <h3 class="seo-h">Внутренняя отделка балкона <span class="seo-geo-inline">Минск и Минская область</span></h3>
        <p>Наша компания предлагает широкий спектр решений для внутренней отделки балконов и лоджий. Клиентам доступны разные варианты оформления: установка панелей ПВХ и МДФ, вагонки, имитации бруса, блок-хауса, монтаж ламината, покраска стен после предварительной подготовки, нанесение декоративной штукатурки, отделка камнем, поклейка обоев и многие другие материалы. Комплексная отделка от компании «Балконика» включает утепление стен, пола, потолка и парапета с использованием пеноплекса, пенофола и других эффективных утеплителей. На все выполненные работы предоставляется гарантия от двух лет. Выезд специалиста на замер и составление сметы выполняются бесплатно!</p>
      </div>
      <div class="seo-col rv" style="--d:.1s">
        <h3 class="seo-h">Объединение балкона <span class="seo-geo-inline">Минск и Минская область</span></h3>
        <p>Совмещение балкона с комнатой или кухонной зоной — решение, заметно повышающее ценность жилья. Демонтаж оконного блока создаёт светлое и открытое пространство, где бывший подоконник становится стильной столешницей. Важно качественно утеплить внешние стены и смонтировать современные ПВХ-окна с двухкамерными стеклопакетами. Благодаря этому обновлённую площадь можно использовать как удобный кабинет, спортивный уголок либо место для игр. Инвестируя в такое решение, вы расширяете возможности квартиры и повышаете её рыночную стоимость!</p>
      </div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section id="reviews">
  <div class="wrap">
    <div class="shead rv">
      <span class="kick">Отзывы</span>
      <h2>Что говорят <em>соседи по Минску</em></h2>
    </div>
    <div class="revs">
      <?php foreach ($reviews as $r): ?>
      <article class="rev rv" style="--d:.12s">
        <div class="stars" aria-label="Оценка 5 из 5">★★★★★</div>
        <p><?= nl2br(e($r['text'])) ?></p>
        <div class="who"><span class="av"><?= e(get_initials($r['name'])) ?></span><span><b><?= e($r['name']) ?></b><small><?= e($r['meta']) ?></small></span></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SEO: сроки ремонта -->
<section id="term">
  <div class="wrap seo-term rv">
    <h3 class="seo-h">Сроки ремонта балкона <span class="seo-geo-inline">Минск и Минская область</span></h3>
    <p>Наши мастера выполняют работы на высоком профессиональном уровне и точно соблюдают сроки, зафиксированные в договоре. Продолжительность ремонта балкона зависит от вида выбранной отделки и используемых материалов. К примеру, обшивка ПВХ-панелями обычно занимает 1–2 дня, тогда как подготовка поверхностей с последующим нанесением декоративной штукатурки, а также укладка плитки или декоративного камня может потребовать от 5 дней и более.</p>
  </div>
</section>

<!-- FAQ -->
<section id="faq">
  <div class="wrap">
    <div class="shead rv">
      <span class="kick">Вопросы</span>
      <h2>Спрашивают <em>перед заказом</em></h2>
    </div>
    <div class="faq">
      <div class="qa rv"><button aria-expanded="false">Сколько времени занимает отделка?<span class="ic" aria-hidden="true">+</span></button><div class="ans"><p>Стандартный балкон 3 м — 3 дня, лоджия 6 м с комплексом работ — до 5 дней. Сроки прописываем в договоре, за просрочку — компенсация.</p></div></div>
      <div class="qa rv"><button aria-expanded="false">Работаете ли зимой?<span class="ic" aria-hidden="true">+</span></button><div class="ans"><p>Да, круглый год. Остекление монтируем при температуре до −15 °C с зимними монтажными лентами, отделка внутри не зависит от погоды.</p></div></div>
      <div class="qa rv"><button aria-expanded="false">Что входит в цену за метр?<span class="ic" aria-hidden="true">+</span></button><div class="ans"><p>Материалы, доставка, монтаж, утепление контура и уборка. Вы платите ровно ту сумму, которая зафиксирована в смете — без скрытых доплат.</p></div></div>
      <div class="qa rv"><button aria-expanded="false">Какая гарантия на работы?<span class="ic" aria-hidden="true">+</span></button><div class="ans"><p>2 года на все работы по договору и до 10 лет гарантии производителя на ПВХ-профили. Гарантийные случаи устраняем бесплатно в течение недели.</p></div></div>
      <div class="qa rv"><button aria-expanded="false">Можно ли оплатить в рассрочку?<span class="ic" aria-hidden="true">+</span></button><div class="ans"><p>Да: 30% аванс после замера, остаток — по этапам работ. Также доступна рассрочка на 4 месяца без процентов.</p></div></div>
    </div>
  </div>
</section>


<!-- CONTACTS -->
<section id="contacts">
  <div class="wrap c-grid">
    <div class="rv">
      <span class="kick">Контакты</span>
      <h2>Начнём с <em>бесплатного замера</em></h2>
      <ul class="c-list">
        <li><span class="c-ic">📍</span><span><b><?= e($site['address'] ?? 'г. Минск') ?></b><span>Выезд замерщика — бесплатно</span></span></li>
        <li><span class="c-ic">🕘</span><span><b><?= e($site['work_time'] ?? 'Пн-Сб 9:00-21:00') ?></b><span>Замер — в удобное для вас время</span></span></li>
        <li><span class="c-ic">🗺️</span><span><b>Минск и Минская область</b><span>Работаем круглый год</span></span></li>
      </ul>
      <div style="margin-top:26px;display:grid;gap:10px">
        <a class="c-phone" style="margin-top:0" href="tel:<?= e($site['phone'] ?? '') ?>"><img class="op-img op-lg" src="<?= ASSETS_URL ?>/images/A1.ico" alt="A1"><?= e($site['phone_display'] ?? '') ?></a>
        <a class="c-phone" style="margin-top:0" href="tel:<?= e($site['phone2'] ?? '') ?>"><img class="op-img op-lg" src="<?= ASSETS_URL ?>/images/MTC.ico" alt="МТС"><?= e($site['phone2_display'] ?? '') ?></a>
      </div>
    </div>
    <div class="form-card rv" style="--d:.15s">
      <form class="callback-form" novalidate>
        <h3>Оставьте заявку</h3>
        <div class="f-row"><label>Ваше имя</label><input class="in" name="name" type="text" autocomplete="name"></div>
        <div class="f-row"><label>Телефон *</label><input class="in" name="phone" type="tel" value="+375" required autocomplete="tel"></div>
        <div class="f-row"><label>Что нужно сделать?</label>
          <select class="in" name="type">
            <option>Отделка балкона / лоджии</option>
            <option>Остекление</option>
            <option>Утепление</option>
            <option>Комплекс под ключ</option>
            <option>Другое / нужна консультация</option>
          </select>
        </div>
        <div class="f-row"><label>Комментарий</label><textarea class="in" name="comment" placeholder="Размеры, адрес, удобное время звонка…"></textarea></div>
        <button class="btn" type="submit" style="width:100%">Получить бесплатный замер</button>
        <p class="f-note">Нажимая кнопку, вы соглашаетесь на обработку персональных данных</p>
        <p class="form-status"></p>
      </form>
      <div class="form-ok" hidden>
        <div class="ok">✓</div>
        <h3>Заявка принята!</h3>
        <p>Перезвоним в течение 15 минут в рабочее время.<br>Спасибо, что выбрали «Балконика».</p>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($sys_page['content'])): ?>
<section class="sys-content wrap">
  <?= $sys_page['content'] ?>
</section>
<?php endif; ?>