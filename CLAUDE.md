# firstSitesClaude — несложные сайты на WordPress в LocalWP

Репозиторий с исходниками сайтов. Живые сайты крутятся в приложении Local (E:\LocalWP_SitesTemp\<сайт>\).
Как запускать сборку и генерацию контента — docs/FAQ.md.

## Структура

- `sites/<сайт>/theme/` — тема сайта. Это настоящие файлы: в LocalWP вместо папки темы стоит junction сюда
  (`E:\LocalWP_SitesTemp\<сайт>\app\public\wp-content\themes\<slug>` → `sites/<сайт>/theme`).
- `sites/<сайт>/texts/` — исходники статей и страниц (формат в скилле wp-site-content), `_categories.txt`, `_authors.json`.
- `sites/<сайт>/images/` — исходные картинки, ушедшие в медиабиблиотеку; `_site-icon.png` — иконка сайта.
- `sites/<сайт>/site.json` — паспорт сайта: путь в Local, домен, slug темы, язык, описание главной, меню, стиль картинок.
- `sites/<сайт>/README.txt` — что создано в админке.
- `.claude/skills/wp-site-new` — сборка нового сайта (анкета, макет, тема + каркас + стартовый контент или пустой сайт).
- `.claude/skills/wp-site-content` — тексты, авторы, импорт и отложенная публикация.
- `.claude/skills/wp-site-images` — иллюстрации и иконка в стиле сайта (svg по умолчанию, pixel, cursor полуручной, ai по API).
- `sites/<сайт>/design/` — макет дизайна на утверждение (`mockup.html`) и пробы стиля картинок cursor (`probe/`).
- `sites/<сайт>/images/src/` — исходники иллюстраций: SVG (провайдер svg), `*.prompt.txt` и `*.cursor.png` (провайдер cursor).
- `sandbox/` — вне git, песочница для тестов скиллов; сайтом не является.
- `docs/pipeline-simple.png`, `docs/pipeline-detailed.png` — схемы пайплайна; исходники и порядок обновления — `docs/pipeline/`.

## Жёсткие правила

- В E:\LocalWP_SitesTemp писать только внутрь папки названного сайта: junction темы, uploads через WP-CLI, база через WP-CLI.
  Ядро, wp-config.php, conf/ и logs/ Local, чужие сайты — не трогать. Никаких заметок, скриптов, CLAUDE.md в LocalWP.
- autosportua, gothemdaily, firstsitecopytest и зеркало provse-news — отрицательные примеры, не открывать как референс.
- Rank Math стоит на каждом сайте (нет — Claude ставит его через WP-CLI); SEO-вывод только его, тема его дополняет
  (brief.md скилла wp-site-new → «SEO»). Проверка SEO — с включённым плагином, второй прогон без него не делать.
- WP-CLI запускать только через `.claude/skills/wp-site-content/scripts/wpx.ps1 -Site <сайт> <аргументы wp>`.
  Аргументы с запятыми брать в одинарные кавычки: `'--fields=ID,post_name'`.
- Перед удалением сайта в Local сначала удалить junction темы (`cmd /c rmdir <путь к junction>`), иначе Local может стереть файлы репозитория.
- Секреты (пароли приложений, токены хостинга) — только в `.env` в корне, он в .gitignore. Дампы базы в репозиторий не класть.
- Коммитить и пушить только по просьбе человека. Сообщения коммитов — только на английском.
- В конце работы над сайтом предложить правки скиллов по итогам (что всплыло, что сломалось), применить после согласия.
- Правка скиллов, CLAUDE.md или docs/FAQ.md — в том же ходе сверить схемы пайплайна (`docs/pipeline/README.md`):
  поправить HTML и `render`, либо `stamp`, если нарисованное не изменилось. Stop-хук напоминает об этом сам.
