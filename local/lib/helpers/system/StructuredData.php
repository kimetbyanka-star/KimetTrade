<?php

declare(strict_types=1);

namespace Kimet\Trade\Helpers\System;

use Bitrix\Main\Type\DateTime;

/**
 * Микроразметка schema.org в формате JSON-LD. Понимают и Google, и Яндекс.
 */
class StructuredData
{
    public const SITE_NAME = 'Меркадор';

    public static function baseUrl(): string
    {
        return 'https://' . SITE_SERVER_NAME;
    }

    public static function url(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : self::baseUrl() . '/' . ltrim($path, '/');
    }

    public static function currentUrl(): string
    {
        global $APPLICATION;
        return self::url($APPLICATION->GetCurPage(false));
    }

    /** Дата в формате ISO 8601 из строки сайта или объекта DateTime */
    public static function iso($value): ?string
    {
        if (!$value) {
            return null;
        }
        try {
            $date = $value instanceof DateTime ? $value : DateTime::createFromUserTime((string)$value);
            return $date->format('c');
        } catch (\Throwable) {
            return null;
        }
    }

    public static function text(?string $html, int $length = 300): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$html), ENT_QUOTES, 'UTF-8')));
        return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length - 1)) . '…' : $text;
    }

    public static function render(array $data): string
    {
        $data = ['@context' => 'https://schema.org'] + $data;
        $json = json_encode(
            self::clean($data),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        );

        return '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }

    /** Организация и сайт: выводятся на всех страницах */
    public static function site(): string
    {
        $organization = [
            '@type' => 'Organization',
            '@id' => self::baseUrl() . '/#organization',
            'name' => self::SITE_NAME,
            'url' => self::baseUrl() . '/',
            'logo' => self::url('/android-chrome-512x512.png'),
            'email' => 'info@mercadoor.ru',
        ];
        $website = [
            '@type' => 'WebSite',
            '@id' => self::baseUrl() . '/#website',
            'name' => self::SITE_NAME,
            'url' => self::baseUrl() . '/',
            'inLanguage' => 'ru-RU',
            'publisher' => ['@id' => self::baseUrl() . '/#organization'],
        ];

        return self::render($organization) . self::render($website);
    }

    /** Статья, обзор или пост блога */
    public static function article(string $type, array $fields): string
    {
        return self::render([
            '@type' => $type,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $fields['url'] ?? self::currentUrl()],
            'headline' => mb_substr((string)($fields['title'] ?? ''), 0, 110),
            'description' => $fields['description'] ?? null,
            'datePublished' => $fields['published'] ?? null,
            'dateModified' => $fields['modified'] ?? ($fields['published'] ?? null),
            'author' => ($fields['author'] ?? null)
                ? ['@type' => 'Person', 'name' => $fields['author']]
                : ['@id' => self::baseUrl() . '/#organization'],
            'publisher' => ['@id' => self::baseUrl() . '/#organization'],
            'inLanguage' => 'ru-RU',
        ]);
    }

    public static function itemList(string $name, array $items): string
    {
        $elements = [];
        foreach (array_values($items) as $i => $item) {
            $elements[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $item['name'], 'url' => self::url($item['url'])];
        }

        return self::render(['@type' => 'ItemList', 'name' => $name, 'itemListElement' => $elements]);
    }

    private static function clean(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = self::clean($value);
            }
            if ($data[$key] === null || $data[$key] === '' || $data[$key] === []) {
                unset($data[$key]);
            }
        }
        return $data;
    }
}
