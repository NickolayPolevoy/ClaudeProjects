Gamedev UA — исходники сайта
============================

Живой сайт
  Папка Local:   E:\LocalWP_SitesTemp\gamedevua\
  Адрес:         http://gamedev.ua/  (домен задан в Local; до 2026-12-12 был gamedevua.local)
  Тема в Local:  E:\LocalWP_SitesTemp\gamedevua\app\public\wp-content\themes\gamedevua
                 — junction на sites\gamedevua\theme этого репозитория (одна копия файлов).
                 Перед удалением сайта в Local: cmd /c rmdir <путь к junction>.
  Slug темы:     gamedevua  (Theme Name: Gamedev UA, Version 1.0.7, text domain gamedevua)
  Язык сайта:    русский (lang="ru-RU" задаёт тема; локаль админки не меняли).

Что лежит здесь
  theme\       тема (живые файлы, см. junction выше)
  texts\       _categories.txt, _authors.json и 19 материалов (формат — скилл wp-site-content)
  images\      19 JPEG 1600x900 (имя = slug) и _site-icon.png 512x512
  site.json    паспорт: домен, палитра, меню, рисунок иконки

Что создано в базе
  Рубрики (5): Индустрия (industriya), Разработка (razrabotka), Геймдизайн (geimdizain),
               Арт и звук (art-i-zvuk), Карьера (karera). «Uncategorized» переименована в «Без рубрики».
  Авторы (9, роль author, вымышленные имена, почты в зоне .invalid):
    Индустрия: Олена Гриценко, Марк Левчук        Разработка: Тарас Мельник, Ирина Бондар
    Геймдизайн: Дмитрий Савчук, Катерина Лысенко   Арт и звук: Анна Зарицкая, Юрий Остапчук
    Карьера: София Ткаченко, Марк Левчук
  Записи (15, по 3 в рубрике, у каждой автор и своя миниатюра, комментарии закрыты):
    Индустрия:  pervyy-reliz-indi-studii, lokalizatsiya-na-ukrainskiy, izdatel-ili-samizdat
    Разработка: vertikalnyy-srez-plan, kontrol-versiy-dlya-igr, optimizatsiya-mobilnoy-igry
    Геймдизайн: pleytest-bez-byudzheta, pervye-pyat-minut, ekonomika-v-tablitse
    Арт и звук: portfolio-3d-hudozhnika, stil-pikselnoy-igry, zvuk-v-indi-igre
    Карьера:    pervaya-rabota-v-geymdeve, testovoe-zadanie, udalennaya-komanda
  Страницы (4): o-proekte (О проекте), avtoram (Авторам), kontakty (Контакты),
               politika-konfidentsialnosti (Политика конфиденциальности; назначена в Настройки → Конфиденциальность).
  Иконка сайта: пиксельный геймпад (site_icon).
  Меню:
    «Шапка»           → primary:       5 рубрик + О проекте
    «Подвал»          → footer:        О проекте, Авторам, Контакты, Политика конфиденциальности
    «Секции главной»  → home_sections: Индустрия, Разработка, Геймдизайн, Авторам, О проекте, Арт и звук, Карьера
  Настройки: описание «Медиа об украинской разработке игр»; главная — лента (show_on_front = posts).
  В корзине: Hello world (#1), Sample Page (#2). Стандартный черновик privacy-policy не трогали (вместо него — своя страница).

Тема
  Главная: лид + секции по меню «Секции главной» (без меню — непустые рубрики).
  Запись: подпись автора, блок «Об авторе» (из биографии пользователя), «Ещё в рубрике».
  Customizer → «Контакты и соцсети»: email, phone, telegram, youtube, instagram, facebook, x, tiktok,
    extra_label + extra_url. Заполнена только почта; телефон-заглушку убрали 2026-12-13.
  SEO (inc/seo.php): JSON-LD (Organization, WebSite, WebPage/CollectionPage/ProfilePage, BreadcrumbList,
    Article + Person, ImageObject), Open Graph и Twitter Cards; молчит, если активен SEO-плагин.
    /page/N/ главной отдаёт 404 (главная собрана из секций и не листается).
    canonical на главной, рубриках и авторах; архивы по датам — noindex, follow.
    Заголовок вкладки записи: поле seo_title (из texts/, мета seo_title), иначе заголовок; « — gamedev.ua»
    отбрасывается, если вместе выходит длиннее 60 знаков.
  Customizer → Свойства сайта → «Описание главной для поисковиков» (theme_mod home_description,
    задаётся из site.json → home_description при импорте). У авторов описание — их биография.
  На главной H1 = название + описание сайта; на мобильном описание видно строкой под названием.
  alt картинок — из медиабиблиотеки (поле alt: в texts/), заголовок записи — только запасной вариант.
  Плагины: Rank Math SEO (seo-by-rank-math). Пока он активен, разметку, описания, canonical, robots, заголовки
    вкладок и карту сайта (/sitemap_index.xml) делает он; его настройки — в site.json → rank_math (импорт переносит).
    Analytics не подключён: на локальном сайте Google данных не даст.
  Гигиена (inc/hardening.php): адреса с заглавными буквами → 301 на строчные; гостям закрыты /wp/v2/users
    и ?author=N (выдавали логины, в т. ч. администратора); из <head> убраны версия WordPress, RSD,
    shortlink, эмодзи; ссылка на ленту комментариев — только когда есть одобренные комментарии.
  Шорткод [external_frame url title caption ratio]; разрешённые хосты — фильтр gamedevua_frame_hosts
    (стартовый список: deepstatemap.live), только https.

За человеком
  - Почта, телефон, соцсети (Внешний вид → Настроить → «Контакты и соцсети»).
  - Адрес виджета карты, если нужен, и страница для него.

История
  2026-12-12  1.0.0 — сборка: тема, 15 записей, 3 страницы, меню.
  2026-12-12  1.0.1 — авторы по рубрикам, подпись и блок автора, иконка сайта; тема переведена на junction.
  2026-12-13  1.0.2 — по SEO-аудиту: schema.org и Open Graph, 404 для /page/N/ главной; ссылки между статьями
              (29 штук); раздел «Кто пишет и как готовятся материалы» на «О проекте»; страница политики
              конфиденциальности в подвале; телефон-заглушка убран из Customizer.
  2026-12-14  1.0.3 — SEO Medium: canonical на архивах, noindex для архивов по датам, описание главной и
              авторов, seo_title у 4 длинных статей, alt из медиабиблиотеки, H1 главной с описанием.
  2026-12-14  1.0.5 — Rank Math (поставил человек): тема уступает ему SEO-вывод; настройки — site.json → rank_math,
              переносит импорт; rank_math_title у 12 записей; 404 для /page/N/ перенесён в pre_handle_404;
              архив пользователя без записей (администратор) — 404 для гостей.
  2026-12-14  1.0.4 — SEO Low: 301 с заглавных букв, закрыт перебор логинов, чистка <head>. llms.txt не делали
              (Google его не использует, а файл в корне сайта Local нарушил бы правила репозитория).
  2026-12-15  1.0.6 — после сборки musicworldua: Rank Math больше не ставит на главной rel="next" на /page/2/ (404),
              og:locale берётся из языка сайта; картинка превью по умолчанию в Rank Math — иконка сайта (импорт),
              теперь og:image есть у главной, рубрик и авторов. check_site.py: 34 адреса, 0 замечаний.
  2026-12-16  1.0.7 — после сборки hardwareua: 404 для гостевых ?author=N и пустых архивов авторов решается
              в pre_handle_404 — раньше Rank Math успевал поставить у такой 404 имя администратора в <title> и index.
              check_site.py (теперь проверяет заголовок и robots у 404): 0 замечаний.
