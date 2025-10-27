<?php

use AnTemplate\AnTemplate;
use AnTemplate\AnTemplateException;

/**
 * Global view helper function - Laravel-style template rendering
 * Outputs content directly (like Laravel's view() helper)
 *
 * @param string $template Template name (without .view.php extension)
 * @param array $data Data to pass to the template
 * @return void Outputs rendered content directly
 * @throws AnTemplateException If no global instance is set or template error occurs
 */
if (!function_exists('view')) {
    function view(string $template, array $data = []): void
    {
        $viewer = AnTemplate::getGlobalInstance();

        if (!$viewer) {
            throw new AnTemplateException(
                'No global AnTemplate instance set. Call AnTemplate::setGlobalInstance() first or use $viewer->render() directly.',
                $template
            );
        }

        echo $viewer->render($template, $data);
    }
}

/**
 * Alternative view helper that returns content instead of echoing
 * Use this when you need the rendered content as a string
 */
if (!function_exists('viewer_content')) {
    function viewer_content(string $template, array $data = []): string
    {
        $viewer = AnTemplate::getGlobalInstance();

        if (!$viewer) {
            throw new AnTemplateException(
                'No global AnTemplate instance set. Call AnTemplate::setGlobalInstance() first.',
                $template
            );
        }

        return $viewer->render($template, $data);
    }
}

/**
 * Helper to set up the global view instance quickly
 *
 * @param string $templatesPath Path to templates directory
 * @param string $cachePath Path to cache directory (optional)
 * @param bool $cacheEnabled Whether to enable caching (default: true)
 * @return AnTemplate The created instance
 */
if (!function_exists('viewer_setup')) {
    function viewer_setup(string $templatesPath, string $cachePath = '', bool $cacheEnabled = true): AnTemplate
    {
        $viewer = new AnTemplate($templatesPath, $cachePath, $cacheEnabled);
        AnTemplate::setGlobalInstance($viewer);
        return $viewer;
    }
}
