<?php
/**
 * CyberShield - View Renderer
 */

class View
{
    /**
     * Render a view file inside a layout.
     *
     * @param string $view   Dot-notation path, e.g. 'dashboard.index'
     * @param array  $data   Variables extracted into view scope
     * @param string $layout Layout name: 'main' | 'admin' | 'auth' | 'none'
     */
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Extract data into local scope
        extract($data, EXTR_SKIP);

        // Resolve view file path
        $viewPath = VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new RuntimeException("View file not found: {$viewPath}");
        }

        // Buffer the view content
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layout === 'none') {
            echo $content;
            return;
        }

        // Render layout with buffered content
        $layoutPath = VIEW_PATH . '/layouts/' . $layout . '.php';

        if (!file_exists($layoutPath)) {
            throw new RuntimeException("Layout file not found: {$layoutPath}");
        }

        require $layoutPath;
    }

    /**
     * Escape output for HTML safety.
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Include a partial view file.
     */
    public static function partial(string $partial, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $path = VIEW_PATH . '/partials/' . str_replace('.', '/', $partial) . '.php';
        if (file_exists($path)) {
            require $path;
        }
    }
}
