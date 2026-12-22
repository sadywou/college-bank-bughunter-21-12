<?php

declare(strict_types=1);

/**
 * Автотесты страницы «BugHunter · ПЗ №13».
 *
 * Запуск:  php tests/pz13.php
 *
 * Поднимает встроенный сервер на временной базе, входит в личный кабинет,
 * проверяет доступ к странице, наличие всех трёх этапов ПЗ №13 и корректность
 * SVG-диаграммы. Рабочая база не изменяется.
 */

const HOST = '127.0.0.1';

$root      = dirname(__DIR__);
$tmpDb     = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'college_bank_pz13_test_' . getmypid() . '.sqlite';
$logFile   = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'college_bank_pz13_server.log';
$cookieJar = [];
$results   = [];

foreach ([$tmpDb, $tmpDb . '-wal', $tmpDb . '-shm'] as $file) {
    @unlink($file);
}

/* ---------- Свободный порт ---------- */

$port = null;

for ($candidate = 8121; $candidate < 8140; $candidate++) {
    $socket = @fsockopen(HOST, $candidate, $errno, $errstr, 0.2);

    if ($socket === false) {
        $port = $candidate;
        break;
    }

    fclose($socket);
}

if ($port === null) {
    fwrite(STDERR, "Не удалось найти свободный порт.\n");
    exit(1);
}

$base = 'http://' . HOST . ':' . $port;

/* ---------- Запуск сервера ---------- */

@unlink($logFile);

$env                = getenv();
$env['APP_DB_FILE'] = $tmpDb;

$server = proc_open(
    [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=E_ALL', '-S', HOST . ':' . $port, '-t', '.'],
    [
        0 => ['pipe', 'r'],
        1 => ['file', $logFile, 'a'],
        2 => ['file', $logFile, 'a'],
    ],
    $pipes,
    $root,
    $env
);

if (!is_resource($server)) {
    fwrite(STDERR, "Не удалось запустить встроенный сервер PHP.\n");
    exit(1);
}

$ready = false;

for ($attempt = 0; $attempt < 100; $attempt++) {
    $socket = @fsockopen(HOST, $port, $errno, $errstr, 0.2);

    if ($socket !== false) {
        fclose($socket);
        $ready = true;
        break;
    }

    usleep(100_000);
}

if (!$ready) {
    proc_terminate($server);
    fwrite(STDERR, "Сервер не ответил на порту {$port}.\n");
    exit(1);
}

/* ---------- HTTP-клиент с cookie ---------- */

function http(string $method, string $url, array $data = []): array
{
    global $cookieJar;

    $headers = ['Connection: close'];

    foreach ($cookieJar as $name => $value) {
        $headers[] = 'Cookie: ' . $name . '=' . $value;
    }

    $http = [
        'method'          => $method,
        'ignore_errors'   => true,
        'follow_location' => 0,
        'timeout'         => 10,
        'header'          => $headers,
    ];

    if ($method === 'POST') {
        $http['header'][] = 'Content-Type: application/x-www-form-urlencoded';
        $http['content']  = http_build_query($data);
    }

    $body      = @file_get_contents($url, false, stream_context_create(['http' => $http]));
    $status    = 0;
    $location  = null;
    $mime      = '';

    foreach ($http_response_header ?? [] as $line) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $match) === 1) {
            $status = (int) $match[1];
            continue;
        }

        if (stripos($line, 'Location:') === 0) {
            $location = trim(substr($line, 9));
            continue;
        }

        if (stripos($line, 'Content-Type:') === 0) {
            $mime = trim(substr($line, 13));
            continue;
        }

        if (stripos($line, 'Set-Cookie:') === 0) {
            $cookie = trim(substr($line, 11));
            [$pair] = explode(';', $cookie, 2);
            [$name, $value] = array_pad(explode('=', $pair, 2), 2, '');

            if ($value === '') {
                unset($cookieJar[$name]);
            } else {
                $cookieJar[$name] = $value;
            }
        }
    }

    return [
        'status'   => $status,
        'body'     => (string) $body,
        'location' => $location,
        'mime'     => $mime,
    ];
}

function csrf(string $html): string
{
    return preg_match('/name="csrf_token" value="([^"]+)"/', $html, $match) === 1 ? $match[1] : '';
}

function check(string $name, bool $ok, string $details = ''): void
{
    global $results;

    $results[] = $ok;
    printf("%s %s%s\n", $ok ? '[ OK ]' : '[FAIL]', $name, ($ok || $details === '') ? '' : ' <- ' . $details);
}

/* ---------- Сценарии ---------- */

$guest = http('GET', $base . '/bughunter.php');
check(
    'Гость: страница BugHunter недоступна, редирект на login.php',
    $guest['status'] === 302 && str_contains((string) $guest['location'], 'login.php'),
    'status=' . $guest['status']
);

$loginPage = http('GET', $base . '/login.php');
$token     = csrf($loginPage['body']);

$login = http('POST', $base . '/login.php', [
    'csrf_token' => $token,
    'email'      => 'aslidin',
    'password'   => '123',
]);
check(
    'Вход в личный кабинет выполнен',
    $login['status'] === 302 && str_contains((string) $login['location'], 'profile.php'),
    'status=' . $login['status']
);

$page = http('GET', $base . '/bughunter.php');
$html = $page['body'];

check('Страница BugHunter открывается (HTTP 200)', $page['status'] === 200, 'status=' . $page['status']);
check(
    'В ответе нет fatal / warning / notice',
    preg_match('~Fatal error|Warning:|Notice:|Deprecated:|Parse error~i', $html) !== 1
);

check(
    'В навигации есть активный пункт «BugHunter · ПЗ №13»',
    str_contains($html, 'href="bughunter.php"') && str_contains($html, 'href="bughunter.php" aria-current="page"')
);

/* Этап 01 */

check(
    'Этап 01: раздел «Спецификация требований» и 7 FR',
    str_contains($html, 'Спецификация требований')
        && substr_count($html, 'class="req-id"') === 7
        && str_contains($html, 'FR-01')
        && str_contains($html, 'FR-07')
);
check(
    'Этап 01: NFR содержит целевые значения из задания',
    str_contains($html, '≤ 300 мс')
        && str_contains($html, '99,5 %')
        && str_contains($html, 'Хеш + HTTPS')
        && str_contains($html, 'Раз в 24 часа')
);

/* Этап 02 */

check(
    'Этап 02: раздел «Матрица ролей CRUD» и все 4 роли',
    str_contains($html, 'Матрица ролей CRUD')
        && str_contains($html, 'Заказчик')
        && str_contains($html, 'Тестировщик')
        && str_contains($html, 'Разработчик')
        && str_contains($html, 'Администратор')
);
check(
    'Этап 02: в матрице используются права C, R, U, D и пропуски «—»',
    str_contains($html, 'perm--c')
        && str_contains($html, 'perm--r')
        && str_contains($html, 'perm--u')
        && str_contains($html, 'perm--d')
        && str_contains($html, 'perm--none')
);
check(
    'Этап 02: матрица охватывает 5 сущностей',
    str_contains($html, 'Projects')
        && str_contains($html, 'Bugs')
        && str_contains($html, 'Comments')
        && str_contains($html, 'Users')
        && str_contains($html, 'BugHistory')
);

/* Этап 03 */

check(
    'Этап 03: раздел «Логическая ER-диаграмма» и подключение SVG',
    str_contains($html, 'Логическая ER-диаграмма')
        && str_contains($html, 'src="assets/bughunter-er.svg"')
        && str_contains($html, 'width="1200" height="900"')
);
check(
    'Этап 03: на странице есть таблицы сущностей и связей 1:M',
    str_contains($html, 'Сущности и атрибуты')
        && str_contains($html, 'Связи 1:M')
        && substr_count($html, 'key--pk') >= 5
        && substr_count($html, 'key--fk') >= 8
);

$svgResponse = http('GET', $base . '/assets/bughunter-er.svg');
$svg          = $svgResponse['body'];
$svgXml       = @simplexml_load_string($svg);

check('SVG-диаграмма отдаётся (HTTP 200)', $svgResponse['status'] === 200, 'status=' . $svgResponse['status']);
check('SVG является корректным XML', $svgXml !== false);
check(
    'SVG содержит все пять сущностей, PK/FK и подписи 1:M',
    str_contains($svg, '>Users<')
        && str_contains($svg, '>Projects<')
        && str_contains($svg, '>Bugs<')
        && str_contains($svg, '>Comments<')
        && str_contains($svg, '>BugHistory<')
        && str_contains($svg, '>PK<')
        && str_contains($svg, '>FK<')
        && str_contains($svg, '1:M')
        && str_contains($svg, 'lead_id')
        && str_contains($svg, 'author_id')
        && str_contains($svg, 'assignee_id')
        && str_contains($svg, 'changed_by')
);

$css = http('GET', $base . '/assets/style.css');
check('CSS со стилями страницы отдаётся (HTTP 200)', $css['status'] === 200, 'status=' . $css['status']);

/* ---------- Итоги ---------- */

$log = is_file($logFile) ? (string) file_get_contents($logFile) : '';
check(
    'В логе сервера нет ошибок PHP',
    preg_match('~Fatal error|Warning:|Notice:|Deprecated:|Parse error~i', $log) !== 1,
    trim($log)
);

$passed = count(array_filter($results));
$total  = count($results);

echo PHP_EOL . sprintf('Пройдено: %d из %d', $passed, $total) . PHP_EOL;

proc_terminate($server);
proc_close($server);

foreach ([$tmpDb, $tmpDb . '-wal', $tmpDb . '-shm', $logFile] as $file) {
    @unlink($file);
}

exit($passed === $total ? 0 : 1);
