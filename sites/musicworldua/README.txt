musicworld.ua — исходники сайта
===============================

Живой сайт
  Папка Local:   E:\LocalWP_SitesTemp\musicworldua\
  Адрес:         http://musicworld.ua.local/
  Тема в Local:  E:\LocalWP_SitesTemp\musicworldua\app\public\wp-content\themes\musicworldua
                 — junction на sites\musicworldua\theme этого репозитория (одна копия файлов).
                 Перед удалением сайта в Local: cmd /c rmdir <путь к junction>.
  Slug темы:     musicworldua  (Theme Name: musicworld.ua, Version 1.0.1, text domain musicworldua)

Ответы анкеты (2026-12-15)
  Контент:       starter — по 3 статьи в каждую из 5 рубрик главной
  Язык · регион: русский · Украина (ru-RU, Europe/Kyiv); язык админки не меняли (английский)
  Дизайн:        с нуля, 2 макета → выбран B «Ночная смена» (design/mockup.html)
  Картинки:      провайдер cursor; стиль утверждён пробами design/probe (обе пробы стали картинками статей
                 domashnyaya-studiya и dengi-klubnogo-kontserta); иконка — svg
  Главная:       лента рубрик (show_on_front = posts)
  Комментарии:   закрыты (у записей импорта и default_comment_status / default_ping_status = closed)

Что лежит здесь
  theme\       тема (живые файлы, см. junction выше)
  texts\       _categories.txt, _authors.json и 18 материалов (формат — скилл wp-site-content)
  images\      18 JPEG 1600x900 (имя = slug), _site-icon.png 512x512;
               images\src\ — *.prompt.txt и *.cursor.png (исходники cursor), _site-icon.svg
  design\      mockup.html (утверждённый макет B), probe\ (пробы стиля картинок cursor)
  site.json    паспорт: домен, язык, регион, анкета, палитра, меню, стиль картинок, настройки Rank Math

Что создано в базе
  Рубрики (5): Индустрия (industriya), Музыканту (muzykantu), Продакшн (prodakshn), Сцена (stsena),
               Культура (kultura). «Uncategorized» переименована в «Разное» (raznoe), она пустая.
  Авторы (7, роль author, вымышленные имена):
    Индустрия: Мирон Белецкий, Дарина Горобец      Музыканту: Таисия Ровенская, Дарина Горобец
    Продакшн:  Остап Кравчинский, Лея Михайлюк     Сцена:     Арсений Лозинский, Злата Гордиенко
    Культура:  Лея Михайлюк, Злата Гордиенко
  Записи (15, по 3 в рубрике, у каждой автор, своя миниатюра и 1–3 ссылки на соседние статьи):
    Индустрия: vyplaty-strimingov, leybl-distribyutor-ili-samizdat, avtorskie-i-smezhnye-prava
    Музыканту: cheklist-reliza-singla, pitching-v-pleylisty, press-kit-muzykanta
    Продакшн:  domashnyaya-studiya, svedenie-i-mastering, gromkost-lufs
    Сцена:     dengi-klubnogo-kontserta, rayder-gruppy, laynap-festivalya
    Культура:  algoritmy-rekomendatsiy, vozvrashchenie-vinila, elektronnye-zhanry
    Даты — с 30 октября по 14 декабря 2026; лид главной — vyplaty-strimingov.
  Страницы (3): o-proekte (с разделом «Кто пишет и как готовятся материалы»), kontakty,
               politika-konfidentsialnosti (назначена в wp_page_for_privacy_policy вручную: там стоял
               ID стандартного черновика).
  Иконка сайта: эквалайзер (лайм + малиновый) на тёмном скруглённом квадрате.
  Меню:
    «Шапка»           → primary:       5 рубрик + О проекте
    «Подвал»          → footer:        О проекте, Контакты, Политика конфиденциальности
    «Секции главной»  → home_sections: Индустрия, Музыканту, О проекте, Продакшн, Сцена, Культура
  Настройки: описание «Медиа о музыкальной индустрии и музыке», timezone_string Europe/Kyiv.
  В корзине: Hello world (#1), Sample Page (#2), черновик privacy-policy (#3).

Тема
  Главная: H1 (название + описание), мозаика из 5 свежих записей (1 большая + 4), секции рубрик рядами по 3
    по меню «Секции главной» (без меню — непустые рубрики); пункт-страница — строка-ссылка.
    Без записей — рубрики с описаниями и ссылки на страницы.
  Запись: метка рубрики, подпись автора с «аватаром»-инициалом, время чтения, блок «Об авторе», «Ещё в рубрике».
  Цвет метки рубрики — лайм / малиновый / фиолетовый по id терма (новая рубрика получает цвет сама).
  Customizer → «Контакты и соцсети»: email, phone, telegram, youtube, instagram, facebook, x, tiktok,
    extra_label + extra_url — пока все пустые, блок «Мы на связи» в подвале не выводится.
  SEO (inc/seo.php) и гигиена (inc/hardening.php) — как у gamedevua (JSON-LD, OG, canonical, noindex дат и
    пустых рубрик, /page/N/ → 404, 301 с заглавных, закрытые /wp/v2/users и ?author=N).
  Плагины: Rank Math SEO (стоял до сборки). Пока он активен, разметку делает он; его настройки — в
    site.json → rank_math. Тема поправляет за ним og:locale (ru_RU вместо локали админки) и убирает rel="next"
    на /page/2/ главной. Картинка превью по умолчанию в Rank Math — иконка сайта (задана вручную).
  Шорткод: [external_frame url="" title="" caption="" ratio="16/9"], разрешённый хост — deepstatemap.live.

Проверено 2026-12-15
  Главная, запись, страница, рубрика, пустая рубрика, автор, поиск с результатом и без, 404 — 1280 и 375 px;
  мобильное меню, Escape, поиск. Обход sitemap_index.xml (32 адреса) и, с выключенным Rank Math,
  wp-sitemap.xml (31): один JSON-LD, og, один canonical, разные description, вкладки ≤ 60, нет PHP Warning,
  внутренние ссылки без 404. Шорткод под гостем и под администратором, почта в Customizer → подвал.

История
  2026-12-15  1.0.0 — сборка: тема, 15 записей, 3 страницы, меню, картинки cursor.
  2026-12-16  1.0.1 — после сборки hardwareua: 404 для гостевых ?author=N и пустых архивов авторов решается
              в pre_handle_404 — раньше Rank Math успевал поставить у такой 404 имя администратора в <title> и index.
              check_site.py (теперь проверяет заголовок и robots у 404): 0 замечаний.
  2026-12-16  1.0.2 — inLanguage в JSON-LD Rank Math — ru-RU (фильтр rank_math/schema/language; был en-US из
              локали админки). Импорт поставил иконку логотипом организации.

За человеком
  Почта и соцсети в Customizer (страница «Контакты» ссылается на подвал).
  Мастер настройки Rank Math, его аккаунт и Analytics (на локальном сайте не работает).
