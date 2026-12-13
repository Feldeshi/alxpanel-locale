# Russian glossary

The terms the Russian pack (`locales/ru.json`) uses for recurring English
words, chosen once so the whole panel reads the same. Follow it when you add
or change a Russian string; if a term reads badly in a particular sentence,
rephrase the sentence rather than switching to a synonym.

The panel itself (Filament) ships its own Russian for its built-in screens
(«Инфопанель», «Создать», «Изменить», «Удалить», «Отменить», «Сохранить»);
the terms below agree with it.

## Style rules

- **Address the reader as «вы», lowercase**: «Ваш тариф», «вы можете»
  only at the start of a sentence; elsewhere «ваш», «вы». No «Вы» with a
  capital letter in the middle of a sentence.
- **Buttons, menu actions and links that do something are infinitives**:
  «Создать сайт», «Удалить», «Перезапустить службу», «Проверить сейчас».
  Not imperatives («Создайте») and not nouns («Создание сайта»).
- **Confirmation questions** keep the infinitive: `Delete :name?` →
  «Удалить :name?».
- **Notifications about something that happened** use a short participle
  agreeing with the subject: `Site created` → «Сайт создан»,
  `Database deleted` → «База данных удалена», `Token deleted` →
  «Токен удален», `Settings saved` → «Настройки сохранены».
- **Headings, labels and column titles are nouns**: «Резервные копии»,
  «Лимит памяти», «Дата и время».
- **Sentence case**: only the first word and proper names are capitalised
  («Настройки веб-сервера», not «Настройки Веб-Сервера»). Lowercase English
  keys (`active`, `failed`, `site`, `accounts`) are pieces used inside other
  text: translate them in lowercase as well.
- **«ё» is not used**: write «е» everywhere («удаленный», «отключен»,
  «еще», «кеш»), as Filament's own Russian does.
- **Product, protocol, file and command names stay in Latin** and are not
  declined: PHP, PHP-FPM, OPcache, Valkey, Redis, MariaDB, MySQL,
  PostgreSQL, phpMyAdmin, Cloudflare, nginx, fail2ban, firewalld, systemd,
  SELinux, restic, YARA, WordPress, Laravel, FileZilla, WinSCP, GitLab, SSH,
  SFTP, FTP, FTPS, TLS, SSL, DNS, HTTP, HTTPS, TCP, UDP, IPv4, IPv6, CIDR,
  TTL, URL, API, CPU, OOM, ED25519, ECDSA, RSA, SHA-256, `cron`, `dnf`,
  `.user.ini`, `php.ini`, `phpinfo()`. Attach a Russian noun with a hyphen or
  put the noun first: «SSH-ключ», «IP-адрес», «DNS-запись», «пул PHP-FPM»,
  «экземпляр Valkey», «задание cron».
- **Keep these exactly as the English has them**, they are names, not words:
  `phpinfo()` in `View phpinfo()`, the file types `.sql` and `.sql.gz`, the
  PHP-FPM modes `ondemand` and `dynamic`, the `queue:` prefix of a task error,
  and `:MM` in `Use HH:MM, 24-hour (e.g. :example).` (`HH` may become «ЧЧ»).
  Input syntax stays Latin too: `m, h, d or w (e.g. 10m)` keeps the letters
  `m`, `h`, `d`, `w` and `10m`.
- **Units in text are Russian abbreviations**: МБ, ГБ, КБ, байт, мин, ч, с,
  дн. (`Disk (MB)` → «Диск (МБ)», `15 min :load` → «15 мин :load»), with a
  space between number and unit. `%` stays as it is.
- **Quotation marks** are guillemets «»: `":name" is a built-in jail.` →
  «:name» — встроенный джейл. Dashes are the long dash with spaces (« — »).
- **No-break spaces are not used**; write a normal space.
- **Placeholders** (`:name`, `:count`, …) are copied exactly, including
  their case; they may move within the sentence. Never add a colon glued to
  a word («Ошибка:причина»): put a space after every colon.
- **Plurals** (`"plural": true` keys) need exactly three forms, separated by
  `|`: one (1, 21, 31 …), few (2–4, 22–24 …), many (0, 5–20, 25 …):
  `:count site|:count sites` → «:count сайт|:count сайта|:count сайтов».
  A plural key whose English has one form, or the same form twice
  (`:count critical`, `:count queued|:count queued`), still gets three
  Russian forms. Every form keeps every placeholder of the key.
  Where a count can be a fraction (CPU cores), or where the plural is picked
  by another number than the one you would decline (`:limit` in
  `:count of :limit processes used`), use a construction that fits any value,
  e.g. «ядер: :count», «использовано процессов: :count из :limit», even if
  the three forms then read the same.
- **Phrases in placeholders**: weekday and month names arrive in the
  nominative («понедельник», «январь»), and cron values can be raw ranges or
  lists («1-5», «1,15»). Do not put them where Russian needs another case or
  an ending; use a «label: value» shape: `At :time on day :day of :month`
  → «В :time, день месяца: :day, месяц: :month»; `At :time on :weekday` →
  «В :time, день недели: :weekday»; `…, only if it is a :weekday` →
  «…, только если день недели: :weekday». Every cron schedule sentence uses
  these three labels. The same for `:feature`, `:link`, `:files`, `:time`
  and other placeholders that receive translated words: «Включить:
  :feature», «См. страницу: :link».
- **Owner pickers** (`Sites of`, `Jobs of`, `Valkey of` …) are questions
  with «Чей / Чья / Чьи», agreeing with the noun: «Чьи сайты», «Чьи
  задания», «Чей Valkey».
- **Status words** are short adjectives or participles that agree with what
  they describe (see the gender column below): an account «активен /
  приостановлен», a site «активен», a task «выполняется / завершена», a
  database «заблокирована», a finding «открыто / отклонено / устранено».
  When the subject is unknown, prefer a form without gender: a verb or a noun
  («Выполняется», «В очереди», «Ошибка», «Готово»), else the neuter
  («Включено», «Отключено»).
- **Natural Russian, not calques**: write what a Russian hosting panel
  (ISPmanager, cPanel in Russian) would say. «Попробуйте позже», not
  «Попробуйте снова позже»; «Нет сайтов», not «Нет сайтов еще».

## Terms

Gender: м. masculine, ж. feminine, ср. neuter; мн. plural only.

| English | Russian | Notes |
| --- | --- | --- |
| access | доступ (м.) | `Give access` → «Предоставить доступ»; `Remote access` → «Удаленный доступ» |
| access grant | право доступа (ср.), мн. права доступа | a user's access to a database |
| account | аккаунт (м.) | the hosting account; not «учетная запись», not «счет» |
| account owner, owner | владелец (м.) | `Owner email` → «Email владельца» |
| action | действие (ср.) | `Actions` → «Действия» |
| active | активен (м.) / активна (ж.) / активно (ср.) | agree with the subject; lowercase `active` is an inline status of an account or site: «активен» |
| add | добавить | `Add key` → «Добавить ключ» |
| address | адрес (м.) | `IP address` → «IP-адрес» |
| admin, administrator | администратор (м.) | `admin panel` → «панель администратора»; lowercase `admin` is a role name: «администратор» |
| agent | агент (м.) | the privileged server agent: «агент сервера» |
| alert | оповещение (ср.) | what the panel reports about a problem; the message that carries it is «уведомление» |
| alias | алиас (м.) | `www alias` → «алиас www» |
| allow / block (firewall) | разрешить / запретить | `Allow` → «Разрешить», `Block` → «Запретить»; `Blocked source` → «Запрещенный источник» |
| allowlist | белый список (м.) | `Allowlist this path?` → «Добавить путь в белый список?» |
| API client | API-клиент (м.) | bare `Client` in API screens is «API-клиент» or «Клиент»; never for a hosting customer |
| apply, applied | применить, применено | |
| automatic | автоматически / автоматический | `Automatic updates` → «Автоматические обновления» |
| background process | фоновый процесс (м.) | long-running customer processes (Node SSR, queue workers) |
| backup (noun) | резервная копия (ж.), мн. резервные копии | short «копия» once the context is clear; not «бэкап» |
| back up (verb) | создать резервную копию | `Back up now` → «Создать копию сейчас» |
| backup destination, destination | место хранения (ср.), мн. места хранения | where backups go (SFTP server, S3 storage) |
| backup job | задание резервного копирования (ср.) | |
| backup password | пароль резервных копий (м.) | |
| ban / unban (fail2ban) | заблокировать / разблокировать | `Banned IPs` → «Заблокированные IP»; `Ban time` → «Время блокировки»; not «забанить» |
| bucket | бакет (м.) | S3 bucket |
| built-in | встроенный | |
| cache | кеш (м.) | `Purge cache` → «Очистить кеш» |
| cancel | отменить | modal button `Cancel` → «Отменить» (as Filament) |
| certificate | сертификат (м.) | issue → «выпустить», re-issue → «перевыпустить», renewal → «продление», self-signed → «самоподписанный» |
| challenge (Cloudflare) | проверка (ж.) | `Managed Challenge`, `JS Challenge` are Cloudflare action names: «Managed Challenge», «JS Challenge» may stay Latin |
| change | изменить | `Change password` → «Изменить пароль»; `Changed` (status) → «Изменено» |
| channel | канал (м.) | `Stable` → «Стабильный», `Test` (channel) → «Тестовый»; `Release channel` → «Канал обновлений» |
| check | проверить, проверка (ж.) | `Check now` → «Проверить сейчас» |
| clone | клонировать | `Clone :database` → «Клонировать :database» |
| command | команда (ж.) | |
| configuration | конфигурация (ж.) | |
| confirm | подтвердить | |
| connection | подключение (ср.) | database and network connections; `Connect` → «Подключить», `Disconnect` → «Отключить» |
| CPU | CPU | `CPU limit` → «Лимит CPU»; `cores` → «ядра» |
| create | создать | `Create plan` → «Создать тариф» |
| credentials | учетные данные (мн.) | `Cloudflare credentials` → «Учетные данные Cloudflare» |
| cron, cron job | задание cron (ср.), мн. задания cron | `root cron` → «cron root» |
| custom | свой / пользовательский | `Custom rules` → «Пользовательские правила» (and «Пользовательское правило …» in its messages); `Custom…` (choice) → «Другое…» |
| customer | клиент (м.) | the hosting customer; `customer panel` → «панель клиента» |
| dashboard | инфопанель (ж.) | Filament's name for the Dashboard page; `Dashboard → Restart PHP-FPM` → «Инфопанель → Перезапустить PHP-FPM» |
| database | база данных (ж.), мн. базы данных | «БД» only in tight labels (`DB busy` → «БД занята») |
| database user | пользователь БД (м.) | |
| default | по умолчанию | `Default` (choice) → «По умолчанию»; `Reset to defaults` → «Сбросить к значениям по умолчанию» |
| delete | удалить | the thing is gone; status `Deleted` → «Удалено», `deleting` → «удаляется» |
| disable / enable | отключить / включить | status `Disabled` → «Отключено», `Enabled` → «Включено» |
| disk | диск (м.) | `Disk used` → «Занято на диске» |
| disk quota | дисковая квота (ж.) | |
| dismiss (finding) | отклонить | `dismissed` → «отклонено» (a finding is ср.) |
| DNS record | DNS-запись (ж.) | `Add record` → «Добавить запись» |
| docroot, document root | корневая папка (ж.) | of a site: «корневая папка сайта» |
| domain | домен (м.) | |
| download / upload | скачать / загрузить | `Upload files` → «Загрузить файлы»; `Max upload size` → «Макс. размер загрузки» |
| drift | расхождение (ср.) | a difference between what the panel expects and the server has |
| edit | изменить | `Edit` → «Изменить», `Edit record` → «Изменить запись» (as Filament) |
| email, email address | email (м.), адрес электронной почты | short labels «Email» |
| error / failed | ошибка (ж.) / не удалось | `Failed` (status) → «Ошибка»; `Backup failed: :reason` → «Резервное копирование не удалось: :reason»; lowercase `failed` → «ошибка» |
| export / import | экспортировать / импортировать; экспорт (м.) / импорт (м.) | |
| file | файл (м.) | `Files` is both a file count (disk usage) and the file manager: «Файлы» fits both |
| file manager | файловый менеджер (м.) | |
| files limit, inodes | лимит файлов (м.), иноды (мн.) | `inodes :percent used` → «иноды: занято :percent» |
| finding (malware) | обнаружение (ср.), мн. обнаружения | statuses: `open` «открыто», `dismissed` «отклонено», `resolved` «устранено» |
| firewall | файрвол (м.) | not «брандмауэр», not «межсетевой экран» |
| folder | папка (ж.) | not «каталог», not «директория»; `Home folder` → «Домашняя папка» |
| FTP login, FTP user | FTP-логин (м.), FTP-пользователь (м.) | |
| home folder | домашняя папка (ж.) | |
| host, hostname | хост (м.), имя хоста (ср.) | |
| hosting provider | хостинг-провайдер (м.) | |
| install, installed | установить, установлено | |
| instance | экземпляр (м.) | `Valkey instance` → «экземпляр Valkey» |
| IP address | IP-адрес (м.) | `Top source IPs` → «Основные IP-источники» |
| jail (fail2ban) | джейл (м.), мн. джейлы | `Stock jail` → «Стандартный джейл»; not «тюрьма» |
| job | задание (ср.) | cron, backup and database jobs |
| key | ключ (м.) | `SSH key` → «SSH-ключ»; `Secret key` → «Секретный ключ» |
| kill | завершить | `OOM kills` → «Завершения OOM» |
| language pack | языковой пакет (м.) | |
| limit | лимит (м.) | `Memory limit` → «Лимит памяти»; `No limit` → «Без ограничений» |
| load | нагрузка (ж.) | system load average |
| lock / unlock | заблокировать / разблокировать | a database over its size limit «заблокирована»; `lockout` → «блокировка входа» |
| log | журнал (м.), мн. журналы | `View log` → «Открыть журнал»; `Log rotation` → «Ротация журналов»; `systemd journal` → «журнал systemd» |
| log in, sign in | войти; вход (м.) | `Sign-in` → «Вход»; `Log in as :user` → «Войти как :user» |
| login (name) | логин (м.) | `Login name` → «Логин» |
| malware scan, scanner | проверка на вредоносный код (ж.), сканер вредоносного кода (м.) | `Scan now` → «Проверить сейчас»; `Rescan` → «Проверить снова»; nightly / full scan → «ночная / полная проверка» |
| manage | управлять | `Manage →` → «Управление →» |
| memory | память (ж.) | |
| module, extension (PHP) | модуль (м.), расширение (ср.) | |
| nameserver | NS-сервер (м.) | |
| never | никогда | as a value: «Никогда» |
| new | новый / новая / новое | `New site` → «Новый сайт»; lowercase `new` (status) → «новое» |
| none | нет | as a value: «Нет» |
| on / off | вкл. / выкл. | `On`, `Off` as values; `Turn on`, `Switch on` → «Включить», `Turn off`, `Switch off` → «Выключить» |
| origin (Cloudflare) | исходный сервер (м.) | |
| override | переопределение (ср.) | `(override)` → «(переопределено)» |
| package | пакет (м.) | |
| panel | панель (ж.) | the alxpanel control panel; `Panel updates` → «Обновления панели» |
| password | пароль (м.) | |
| path | путь (м.) | |
| pending | ожидает | `pending` (status) → «ожидает»; `updates pending` → «ожидающие обновления» |
| PHP version | версия PHP (ж.) | |
| PHP-FPM pool | пул PHP-FPM (м.) | |
| plan | тариф (м.), мн. тарифы | the hosting plan; not «план» |
| port | порт (м.) | |
| privileges | привилегии (мн.) | |
| process | процесс (м.) | |
| process manager | менеджер процессов (м.) | |
| proxied (Cloudflare) | проксируется | `DNS only` → «Только DNS» |
| purge (cache) | очистить | `Purge everything` → «Очистить все» |
| queue, queued | очередь (ж.), в очереди | |
| quota | квота (ж.) | |
| rebuild (after a recovery) | воссоздать; воссоздание (ср.) | accounts, sites and databases made again, empty, on the new server; not «восстановить», which is content coming back from backups |
| reboot | перезагрузка (ж.), перезагрузить | the server; `Reboot needed` → «Нужна перезагрузка» |
| recovery | восстановление (ср.) | `Recovery mode` → «Режим восстановления»; `After recovery` → «После восстановления»; `End recovery` → «Завершить восстановление»; `lost server` → «утраченный сервер» |
| recovery bundle, bundle | архив восстановления (м.), архив | not «пакет», which is a package; its `location` → «расположение»; `recovery sheet` → «лист восстановления», `recovery key` → «ключ восстановления» |
| held, on hold (after a recovery) | отложен / удерживается | an item waiting for the admin's decision is «отложенный пункт»; a backup schedule on hold «удерживается»; not «приостановлен», which is a suspended account |
| record | запись (ж.) | DNS record |
| refresh | обновить | page or data; not a software update |
| release | выпуск (м.), релиз (м.) | `Release notes` → «Примечания к выпуску» |
| release (an account after a recovery) | вернуть в работу | `Release` → «Вернуть в работу»; its cron jobs, processes and backups run again |
| reload | перезагрузить конфигурацию | service reload; `Reloading` → «Перезагрузка конфигурации» |
| remote access | удаленный доступ (м.) | |
| remove | удалить / убрать | «удалить» when the thing is gone; «убрать» when it only leaves a list (`Remove from list` → «Убрать из списка») |
| reset | сбросить | |
| resource limits | лимиты ресурсов (мн.) | |
| restart | перезапустить; перезапуск (м.) | services, workers; `Restart needed` → «Нужен перезапуск» |
| restore | восстановить; восстановление (ср.) | from a backup |
| retry | повторить | |
| revoke | отозвать | tokens, grants |
| rollback, roll back | откат (м.), откатить | `Rolled back` → «Откачено» |
| rotate (token, logs) | заменить (token) / ротация (logs) | `Rotate` (token) → «Заменить» |
| rule | правило (ср.) | |
| run (noun) / run (verb) | запуск (м.) / запустить, выполнять | `Last run` → «Последний запуск»; `Run now` → «Запустить сейчас» |
| running | выполняется / работает | tasks, jobs «выполняется»; services, processes «работает» |
| save, saved | сохранить, сохранено | `Saving…` → «Сохранение…» |
| schedule, scheduled | расписание (ср.), по расписанию | `Run on schedule` → «Запускать по расписанию» |
| security update | обновление безопасности (ср.) | severity `critical / important / moderate / low` → «критическое / важное / среднее / низкое» (agree with «обновление», ср.) |
| server | сервер (м.) | |
| service | служба (ж.) | systemd services; `Hosting services` → «Службы хостинга» |
| settings | настройки (мн.) | |
| site | сайт (м.) | |
| size | размер (м.) | |
| snapshot | снимок (м.) | taken before a panel upgrade |
| SSH key | SSH-ключ (м.) | |
| stable | стабильный | the channel |
| start / stop | запустить / остановить | status `Started` → «Запущено», `Stopped` → «Остановлено» |
| status | статус (м.) | |
| storage | хранилище (ср.) | `Customer storage` → «Хранилище клиентов»; `S3-compatible storage` → «S3-совместимое хранилище» |
| suspend / unsuspend | приостановить / возобновить | `suspended` → «приостановлен» (account); `Suspend for abuse` → «Приостановить за нарушение» |
| switch | переключить | `Switching to PHP :version` → «Переключение на PHP :version» |
| sync | синхронизация (ж.) | `In sync` → «Синхронизировано» |
| task | задача (ж.), мн. задачи | panel tasks; `Task worker` → «Обработчик задач» |
| test (connection) | проверить | `Test connection` → «Проверить подключение»; `Not tested` → «Не проверено» |
| throttled | ограничено | CPU throttling: «ограничение CPU» |
| time zone | часовой пояс (м.) | |
| token | токен (м.) | |
| two-factor | двухфакторная аутентификация (ж.) | `Two-factor` (label) → «Двухфакторная аутентификация»; `Two-factor sign-in` → «Двухфакторный вход»; not «2FA» |
| under attack (Cloudflare) | «Под атакой» | |
| unknown | неизвестно | lowercase status `unknown` → «неизвестно» |
| update (OS packages), update (panel) | обновление (ср.), обновить | `Update now` → «Обновить сейчас»; `Up to date` → «Обновлений нет» |
| upgrade (panel) | обновление (ср.) | the panel's own upgrade with a snapshot; Russian does not separate update and upgrade: «обновление панели» |
| uptime | время работы (ср.) | |
| usage | использование (ср.) | `Plan usage` → «Использование тарифа»; `Disk usage` → «Занято на диске» |
| used | занято / использовано | disk, memory «занято»; counts «использовано» |
| user | пользователь (м.) | |
| username | имя пользователя (ср.) | |
| version | версия (ж.) | |
| view | открыть / просмотреть | `View log` → «Открыть журнал» |
| web server | веб-сервер (м.) | |
| worker | обработчик (м.) | `usage worker` → «обработчик учета использования» |
| zone | зона (ж.) | Cloudflare zone; `Time zone` → «Часовой пояс» |
