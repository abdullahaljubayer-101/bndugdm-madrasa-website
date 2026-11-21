<?php
// Loads KEY=VALUE pairs from the .env file next to this script.
// Values already set in the server environment win over the file.
function load_env($path)
{
  if (!is_readable($path)) return;

  foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;

    list($key, $value) = explode('=', $line, 2);
    $key = trim($key);
    $value = trim($value);

    // Strip optional surrounding quotes.
    if (strlen($value) > 1 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
      $value = substr($value, 1, -1);
    }

    if (getenv($key) === false) {
      putenv("$key=$value");
      $_ENV[$key] = $value;
    }
  }
}

function env($key, $default = null)
{
  $value = getenv($key);
  return $value === false ? $default : $value;
}

load_env(__DIR__ . '/.env');
