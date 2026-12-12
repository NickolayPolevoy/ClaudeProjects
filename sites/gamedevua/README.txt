Gamedev UA — исходники сайта
============================

Живой сайт
  Папка Local:   E:\LocalWP_SitesTemp\gamedevua\
  Адрес:         http://gamedev.ua/  (домен задан в Local; до 2026-12-12 был gamedevua.local)
  Тема в Local:  E:\LocalWP_SitesTemp\gamedevua\app\public\wp-content\themes\gamedevua
                 — junction на sites\gamedevua\theme этого репозитория (одна копия файлов).
                 Перед удалением сайта в Local: cmd /c rmdir <путь к junction>.
  Slug темы:     gamedevua  (Theme Name: Gamedev UA, Version 1.0.1, text domain gamedevua)
  Язык сайта:    русский (lang="ru-RU" задаёт тема; локаль админки не меняли).

Что лежит здесь
  theme\       тема (живые файлы, см. junction выше)
  texts\       _categories.txt, _authors.json и 18 материалов (формат — скилл wp-site-content)
  images\      18 JPEG 1600x900 (имя = slug) и _site-icon.png 512x512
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
  Страницы (3): o-proekte (О проекте), avtoram (Авторам), kontakty (Контакты).
  Иконка сайта: пиксельный геймпад (site_icon).
  Меню:
    «Шапка»           → primary:       5 рубрик + О проекте
    «Подвал»          → footer:        О проекте, Авторам, Контакты
    «Секции главной»  → home_sections: Индустрия, Разработка, Геймдизайн, Авторам, О проекте, Арт и звук, Карьера
  Настройки: описание «Медиа об украинской разработке игр»; главная — лента (show_on_front = posts).
  В корзине: Hello world (#1), Sample Page (#2). Черновик privacy-policy не трогали.

Тема
  Главная: лид + секции по меню «Секции главной» (без меню — непустые рубрики).
  Запись: подпись автора, блок «Об авторе» (из биографии пользователя), «Ещё в рубрике».
  Customizer → «Контакты и соцсети»: email, phone, telegram, youtube, instagram, facebook, x, tiktok,
    extra_label + extra_url. Сейчас все пустые — блок в подвале скрыт.
  Шорткод [external_frame url title caption ratio]; разрешённые хосты — фильтр gamedevua_frame_hosts
    (стартовый список: deepstatemap.live), только https.

За человеком
  - Почта, телефон, соцсети (Внешний вид → Настроить → «Контакты и соцсети»).
  - Адрес виджета карты, если нужен, и страница для него.

История
  2026-12-12  1.0.0 — сборка: тема, 15 записей, 3 страницы, меню.
  2026-12-12  1.0.1 — авторы по рубрикам, подпись и блок автора, иконка сайта; тема переведена на junction.
