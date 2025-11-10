<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class Breadcrumb
{
    /**
     * Generate breadcrumbs based on route name, route defaults,
     * and model route binding.
     */
    public static function generate()
    {
        $route = Route::current();
        if (! $route || ! $route->getName()) {
            return [];
        }

        $name = $route->getName();
        $segments = explode('.', $name);

        $breadcrumbs = [];
        $path = '';

        foreach ($segments as $i => $segment) {
            // Build route name incrementally (events.index, events.show, etc.)
            $path .= ($i === 0 ? '' : '.').$segment;

            $label = self::resolveLabel($route, $segment);

            // Only give URL for breadcrumb items except last segment
            $url = null;
            if ($i < count($segments) - 1) {
                if (Route::has($path)) {
                    try {
                        $url = route($path, self::extractParams($route));
                    } catch (\Throwable $e) {
                        $url = null;
                    }
                }
            }

            $breadcrumbs[] = (object) [
                'label' => $label,
                'url' => $url,
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Resolve label:
     * 1. route->defaults('breadcrumb')
     * 2. model->getBreadcrumbLabel()
     * 3. "Events", "Show" via Str::headline()
     */
    protected static function resolveLabel($route, string $segment): string
    {
        // 1. Explicit label from route defaults
        if ($label = $route->defaults[$segment.'_breadcrumb'] ?? null) {
            return $label;
        }

        // 2. Model route binding
        $param = $route->parameter($segment);
        if ($param && is_object($param)) {
            // If model has custom method
            if (method_exists($param, 'getBreadcrumbLabel')) {
                return $param->getBreadcrumbLabel();
            }

            // Fallback to model 'name' or 'title'
            foreach (['name', 'title'] as $field) {
                if (isset($param->{$field})) {
                    return $param->{$field};
                }
            }
        }

        // 3. Fallback: headline from segment
        return Str::headline($segment);
    }

    /**
     * Extract parameters for URL generation,
     * but do NOT display HashIDs in label.
     */
    protected static function extractParams($route): array
    {
        return collect($route->parameters())
            ->map(function ($param) {
                // If model implements getRouteKey(), use it
                if (is_object($param) && method_exists($param, 'getRouteKey')) {
                    return $param->getRouteKey(); // hashed ID safe
                }

                return $param;
            })
            ->toArray();
    }
}
