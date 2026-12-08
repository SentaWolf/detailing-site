<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;

class ServiceSlugGeneratorPlugin extends Plugin
{
    public static function getSubscribedEvents()
    {
        return [
            'onAdminSave' => ['onAdminSave', 0],
        ];
    }

    public function onAdminSave(Event $event)
    {
        $object = $event['object'];

        if (!method_exists($object, 'header')) {
            return;
        }

        $header = $object->header();

        if (!isset($header->services_categories)) {
            return;
        }

        $categories = (array) $header->services_categories;

        foreach ($categories as &$cat) {
            if (!empty($cat['label'])) {
                $cat['slug'] = self::transliterate($cat['label']);
            }
        }
        unset($cat);

        $object->modifyHeader('services_categories', $categories);
    }

    private static function transliterate(string $text): string
    {
        $map = [
            'а' => 'a',  'б' => 'b',  'в' => 'v',  'г' => 'g',
            'д' => 'd',  'е' => 'e',  'ё' => 'e',  'ж' => 'zh',
            'з' => 'z',  'и' => 'i',  'й' => 'y',  'к' => 'k',
            'л' => 'l',  'м' => 'm',  'н' => 'n',  'о' => 'o',
            'п' => 'p',  'р' => 'r',  'с' => 's',  'т' => 't',
            'у' => 'u',  'ф' => 'f',  'х' => 'h',  'ц' => 'ts',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch','ъ' => '',
            'ы' => 'y',  'ь' => '',   'э' => 'e',  'ю' => 'yu',
            'я' => 'ya', ' ' => '-',
        ];

        $text = trim($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9\-]/', '', $text);
        $text = preg_replace('/-+/', '-', $text);
        $text = trim($text, '-');

        return $text;
    }
}