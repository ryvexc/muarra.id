<?php

if (!function_exists('lang')) {
  function lang(string $keyword, string $selectedLanguage = 'id'): string
  {
    $path = resource_path("lang/{$selectedLanguage}.json");

    if (!file_exists($path)) {
      return $keyword;
    }

    $translations = json_decode(file_get_contents($path), true);

    return $translations[$keyword] ?? $keyword;
  }
}
