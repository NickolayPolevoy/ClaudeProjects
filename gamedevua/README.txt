Gamedev UA — архив сделанного (копия; живой сайт — в LocalWP)
==============================================================

Живой сайт
  Папка Local:   E:\LocalWP_SitesTemp\gamedevua\
  Адрес:         http://gamedevua.local/
  Тема:          E:\LocalWP_SitesTemp\gamedevua\app\public\wp-content\themes\gamedevua\
  Slug темы:     gamedevua  (Theme Name: Gamedev UA, Version 1.0.0, text domain gamedevua)
  Режим:         NEW, классическая тема, активна.
  Язык сайта:    русский (lang="ru-RU" задаёт тема; локаль админки не меняли).

Если копии разошлись, верна версия в LocalWP.

Состав архива
  theme\    полная копия темы на момент сдачи
  texts\    исходные тексты: _categories.txt (рубрики) и 18 файлов материалов
            (шапка с title/slug/рубрикой/датой/анонсом/alt, ниже тело)
  images\   18 JPEG 1600x900, сгенерированных процедурно (Python + Pillow),
            по одному на материал; имя файла = slug материала

Что создано в базе
  Рубрики (5): Индустрия (industriya), Разработка (razrabotka), Геймдизайн (geimdizain),
               Арт и звук (art-i-zvuk), Карьера (karera). «Uncategorized» переименована в «Без рубрики».
  Записи (15, по 3 в рубрике, у каждой своя миниатюра, комментарии закрыты):
    Индустрия:  pervyy-reliz-indi-studii, lokalizatsiya-na-ukrainskiy, izdatel-ili-samizdat
    Разработка: vertikalnyy-srez-plan, kontrol-versiy-dlya-igr, optimizatsiya-mobilnoy-igry
    Геймдизайн: pleytest-bez-byudzheta, pervye-pyat-minut, ekonomika-v-tablitse
    Арт и звук: portfolio-3d-hudozhnika, stil-pikselnoy-igry, zvuk-v-indi-igre
    Карьера:    pervaya-rabota-v-geymdeve, testovoe-zadanie, udalennaya-komanda
  Страницы (3, с миниатюрами): o-proekte (О проекте), avtoram (Авторам), kontakty (Контакты).
  Медиабиблиотека: 18 вложений, alt на русском по содержанию кадра.
  Меню:
    «Шапка»           → область primary:       5 рубрик + О проекте
    «Подвал»          → область footer:        О проекте, Авторам, Контакты
    «Секции главной»  → область home_sections: Индустрия, Разработка, Геймдизайн,
                                               Авторам, О проекте, Арт и звук, Карьера
  Настройки: описание сайта «Медиа об украинской разработке игр»; главная — лента (show_on_front = posts).
  В корзине (восстановимы): Hello world (#1), Sample Page (#2). Черновик privacy-policy не трогали.

Как устроена тема
  Главная: лид (свежая запись с миниатюрой) и секции по порядку меню «Секции главной».
    Пункт-рубрика даёт 3 записи рубрики, пункт-страница — плашку-ссылку.
    Без меню секции берутся из непустых рубрик (get_categories, hide_empty).
  Customizer → «Контакты и соцсети»: email, phone, telegram, youtube, instagram, facebook,
    x, tiktok, extra_label + extra_url. Пустые поля не выводятся (сейчас пусты все).
  Шорткод: [external_frame url="https://..." title="..." caption="..." ratio="16/9"]
    Разрешённые хосты: gamedevua_frame_hosts() → фильтр 'gamedevua_frame_hosts',
    стартовый список: deepstatemap.live (и поддомены). Только https.

За человеком
  - Почта, телефон, соцсети: Внешний вид → Настроить → «Контакты и соцсети».
  - Адрес виджета карты (если нужен) и страница для него. Чужой хост добавляется в список
    разрешённых только по прямой просьбе.
