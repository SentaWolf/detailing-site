<?php

namespace Grav\Theme;

use Grav\Common\Theme;
use Grav\Common\Grav;

class DetailingTheme extends Theme
{
    public static function getServiceCategories(): array
    {
        $grav = Grav::instance();
        $options = [];

        if (isset($grav['admin'])) {
            $route = $grav['admin']->route;
            if (!$route) {
                $route = $grav['uri']->param('route') ?: '';
            }

            $pages = $grav['pages'];
            $page = $pages->dispatch('/' . ltrim($route, '/'));

            if ($page) {
                $header = (array) $page->header();
                $categories = $header['services_categories'] ?? [];
                
                foreach ($categories as $cat) {
                    if (!empty($cat['slug']) && !empty($cat['label'])) {
                        $options[$cat['slug']] = $cat['label'];
                    }
                }
                return $options;
            }
        }

        $page = $grav['page'] ?? null;
        if ($page && method_exists($page, 'header')) {
            $header = (array) $page->header();
            $categories = $header['services_categories'] ?? [];
            foreach ($categories as $cat) {
                if (!empty($cat['slug']) && !empty($cat['label'])) {
                    $options[$cat['slug']] = $cat['label'];
                }
            }
        }

        return $options;
    }
}