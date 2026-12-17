Sonnet Mythology — медиа о мифах разных культур (английский, США)

Local:      E:\LocalWP_SitesTemp\sonnet-mythologycom
Адрес:      http://sonnet-mythologycom.local (домен в настройках WP — sonnet-mythology.com)
Тема:       sonnet-mythology 1.0.0, исходники sites/sonnet-mythologycom/theme
            (junction app\public\wp-content\themes\sonnet-mythology)
Плагины:    Rank Math (стоял до сборки; шаг подключения аккаунта пропущен опцией rank_math_registration_skip)

Анкета (2026-12-17)
  Контент:   стартовые статьи, 3 рубрики по 3
  Язык:      en-US, US, America/New_York; админка английская
  Дизайн:    с нуля по тематике; макет design/mockup.html (1 вариант) и пробы cursor design/probe
  Картинки:  cursor (стиль — site.json → images: музейное фото одного артефакта на индиго)
  Главная:   лента, вид «флагман» (site.json → home_layout: flagship); комментарии выключены

Что в админке
  Рубрики:   Misconceptions, Rethought, Still Disputed; Notes (стандартная, пустая)
  Записи:    9, по 3 в рубрике
  Страницы:  About, Contact, Privacy Policy
  Авторы:    iris-calloway, tobias-renwick (Misconceptions); maren-ashgrove, dara-whitlock (Rethought);
             corin-vasey, nell-ardmore (Still Disputed) — вымышленные, об этом сказано на About
  Меню:      Header (3 рубрики + About), Footer (About, Contact, Privacy Policy),
             Home sections (3 рубрики + About ссылкой под плитками)
  Иконка:    images/_site-icon.png (знак-меандр, как в логотипе)
  Корзина:   Hello world, Sample Page, черновик Privacy Policy от WordPress

Главная (флагман)
  H1 = название сайта + слоган (Настройки → Общие), виден на любой ширине.
  Флагман — закреплённая запись (Записи → «Закрепить в начале списка»), иначе самая свежая.
  Справа (на узком экране ниже) список «Latest»: следующие 5 записей без флагмана.
  Ниже плитки рубрик из меню Home sections: описание, число статей, заголовок новейшей.
  Пункты-страницы меню Home sections выводятся ссылками под плитками.
  Нет записей — пустое состояние: плашка и плитки рубрик с описаниями.
  Вёрстка флагмана — template-parts/flagship.php, list-item.php, rubric-tile.php, front-page.php;
  выбор флагмана — sonnet_mythology_flagship_post() в inc/template-tags.php.

Customizer → Contacts & social
  email, phone, telegram, youtube, instagram, facebook, x, tiktok, своя ссылка.
  Пустые поля не выводятся; сейчас все пустые, в подвале только RSS.

Шорткод
  [external_frame url="" title="" caption="" ratio="16/9"] — только https и хост deepstatemap.live.
  На сайте не используется.

Проверки (2026-12-17)
  check_content.py — без замечаний; check_site.py --admin Nick --lang en-US — замечаний 0;
  375/960/1280 без горизонтального переполнения; меню и поиск открываются, Escape закрывает;
  закреплённая запись становится флагманом; пустое состояние главной проверено на черновиках (записи возвращены).

За человеком
  - почта и соцсети в Customizer (Contact отсылает к подвалу);
  - выборочно проверить факты в статьях (писались по памяти, формулировки осторожные);
  - прочитать About и Privacy Policy;
  - мастер и аккаунт Rank Math, подключение Google — по желанию.

История
  2026-12-17  сборка сайта; первая тема с «флагманской» главной.
