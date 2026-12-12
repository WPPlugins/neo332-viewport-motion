<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class neo332_viewport_motion_Plugin
{
    protected $file;
    protected $root;
    protected $prefix;
    protected array $pages = [];

    public function __construct(string $file)
    {
        $this->file = $file;
        $this->root = dirname($file);
        $this->prefix = str_replace('-', '_', basename($this->root));

        add_action('admin_menu', [$this, 'set_menu']);        
        add_action('wp_enqueue_scripts', [$this, 'set_scripts_frontend']);
        add_action('wp_enqueue_scripts', [$this, 'set_styles_frontend']);
        add_action('admin_init', [$this, 'save_settings']);
    }


    public function set_menu(): void
    {
        // 1 читаем файлы
        $path = $this->root . '/pages';
        if (!is_dir($path)) {
            return;
        }
        $files = glob($path . '/*.php') ?: [];

        // составляем дерево из файлов
        foreach ($files as $file) {
            $filename = basename($file, '.php');

            if (!preg_match(
                '/^(\d+)_([^_]+)(?:_(\d+)_([^_]+))?$/',
                $filename,
                $matches
            )) {
                continue;
            }

            $menuOrder = (int) $matches[1];
            $menuName = $matches[2];

            $menuItemTitle = $this->get_page_title($file, $menuName, 'menuItemTitle');

            if (!isset($this->pages[$menuOrder])) {
                $this->pages[$menuOrder] = [
                    'name' => $menuName,
                    'title' => $menuItemTitle,
                    'file' => null,
                    'tabs' => [],
                ];
            }

            if (isset($matches[3])) {
                $tabOrder = (int) $matches[3];
                $tabName = $matches[4];
                // $tabTitle = $this->get_page_title($file, $tabName);
                $tabTitle = $this->get_page_title($file, $tabName, 'TabTitle');

                $this->pages[$menuOrder]['tabs'][$tabOrder] = [
                    'name' => $tabName,
                    'title' => $tabTitle,
                    'file' => $file,
                ];
            } else {
                $this->pages[$menuOrder]['file'] = $file;
            }
        } // foreach ($files as $file) {

        // если нет страници с номером 1 выходим
        if (!isset($this->pages[1])) {
            return;
        }

        /*
         * Главное меню
         */

        $slug = $this->prefix;

        $pluginName = $this->get_plugin_name();
        if ($this->pages[1]['file']!= null) {
            $menuTitle = $this->get_page_title($this->pages[1]['file'], $pluginName, 'menuTitle');
        } else {
            $menuTitle = $this->get_page_title($this->pages[1]['tabs'][1]['file'], $pluginName, 'menuTitle');
        }
        
        add_menu_page(
            $pluginName,
            $menuTitle,
            'manage_options',
            $slug,
            [$this, 'render_main'],
            'dashicons-visibility'
        );

        add_submenu_page(
            $slug,
            ucfirst($this->pages[1]['name']),
            ucfirst($this->pages[1]['title']),
            'manage_options',
            $slug,
            [$this, 'render_main']
        );

        /*
         * Остальные страницы — submenu
         */
        foreach ($this->pages as $menuOrder => $menu) {
            if ($menuOrder === 1) {
                continue;
            }

            add_submenu_page(
                $slug,
                ucfirst($menu['name']),
                ucfirst($menu['title']),
                'manage_options',
                $slug . '-' . $menuOrder,
                function () use ($menuOrder) {
                    $this->render($menuOrder);
                }
            );
        }
    }

    public function render_main(): void
    {
        $this->render(1);
    }

    protected function render(int $menuOrder): void
    {
        if (!isset($this->pages[$menuOrder])) {
            return;
        }

        $menu = $this->pages[$menuOrder];

        echo '<div class="wrap">';

        /*
         * Есть вкладки
         */
        if (!empty($menu['tabs'])) {
            $tabs = $menu['tabs'];

            ksort($tabs);

            $activeTab = isset($_GET['tab'])
                ? (int) $_GET['tab']
                : array_key_first($tabs);

            if (!isset($tabs[$activeTab])) {
                $activeTab = array_key_first($tabs);
            }

            echo '<nav class="nav-tab-wrapper">';
            
            foreach ($tabs as $tabOrder => $tab) {
                $slug = $menuOrder === 1
                    ? $this->prefix
                    : $this->prefix . '-' . $menuOrder;

                $url = admin_url(
                    'admin.php?page=' . $slug . '&tab=' . $tabOrder
                );

                $class = $tabOrder === $activeTab
                    ? 'nav-tab nav-tab-active'
                    : 'nav-tab';

                echo '<a href="' . esc_url($url) . '" class="' . esc_attr($class) . '">';
                echo esc_html(ucfirst($tab['title']));
                echo '</a>';
            }

            echo '</nav>';

            if (isset($tabs[$activeTab])) {
                include $tabs[$activeTab]['file'];
            }

        /*
         * Обычная страница
         */
        } elseif ($menu['file']) {
            include $menu['file'];
        }

        echo '</div>';
    }


    protected function get_page_title(
        string $file,
        string $default,
        string $field = 'menuTitle'
    ): string {
        $content = file_get_contents($file);

        if (preg_match('/' . preg_quote($field, '/') . ':\s*([^\r\n]+)/i', $content, $matches)) {
            return trim($matches[1]);
        }

        return $default;
    }

    public function set_scripts_frontend()
    {
        $path = $this->root . '/js';

        if (!is_dir($path)) {
            return;
        }

        $files = glob($path . '/*.js') ?: [];

        $assets = [];

        foreach ($files as $file) {
            $name = basename($file, '.js');

            if (!preg_match(
                '/^1-(\d+)--(.+?)(?:--(.+))?$/',
                $name,
                $matches
            )) {
                continue;
            }

            if (!$this->check_asset_conditions($file)) {
                continue;
            }

            $assets[] = [
                'order' => (int) $matches[1],
                'handle' => $matches[2],
                'deps' => !empty($matches[3])
                    ? array_filter(explode(',', $matches[3]))
                    : [],
                'file' => $file,
            ];
        }

        usort($assets, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        foreach ($assets as $asset) {

            $variables = $this->get_script_variables($asset['file']);

            // наш код if $asset['handle'] === id
            //...

            if ($asset['handle'] === 'scroll-reveal') {
                $settings = get_option(
                    $this->prefix . '_settings',
                    []
                );

                $settings = wp_parse_args(
                    $settings,
                    [
                        'mode' => 'both',
                        'duration' => 600,
                    ]
                );

                if (!in_array($settings['mode'], ['auto', 'manual', 'both'], true)) {
                    $settings['mode'] = 'both';
                }

                $settings['duration'] = max(
                    200,
                    min(1500, absint($settings['duration']))
                );

                $variables['settings'] = [
                    'mode' => $settings['mode'],
                    'duration' => $settings['duration'],
                ];
            }

            wp_enqueue_script(
                $asset['handle'],
                plugins_url(
                    'js/' . basename($asset['file']),
                    $this->file
                ),
                $asset['deps'],
                filemtime($asset['file']),
                true
            );

            if (!empty($variables)) {
                wp_add_inline_script(
                    $asset['handle'],
                    'window[' . wp_json_encode($this->prefix) . '] = ' .
                        wp_json_encode($variables) . ';',
                    'before'
                );
            }
        }
    }


    public function set_styles_frontend()
    {
        $path = $this->root . '/css';

        if (!is_dir($path)) {
            return;
        }

        $files = glob($path . '/*.css') ?: [];

        $assets = [];

        foreach ($files as $file) {
            $name = basename($file, '.css');

            if (!preg_match(
                '/^1-(\d+)--(.+)$/',
                $name,
                $matches
            )) {
                continue;
            }

            if (!$this->check_asset_conditions($file)) {
                continue;
            }

            $assets[] = [
                'order' => (int) $matches[1],
                'handle' => $matches[2],
                'file' => $file,
            ];
        }

        usort($assets, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        foreach ($assets as $asset) {
            wp_enqueue_style(
                $asset['handle'],
                plugins_url(
                    'css/' . basename($asset['file']),
                    $this->file
                ),
                [],
                filemtime($asset['file'])
            );
        }
    }


    protected function check_asset_conditions($file, $admin_page = '')
    {
        $content = file_get_contents($file);

        if ($content === false) {
            return false;
        }

        /*
         * is_page
         *
         * Один ряд:
         * is_page: calculator, services
         *
         * OR внутри условия.
         */
        if (preg_match('/^\s*\*?\s*is_page:\s*(.+)$/mi', $content, $matches)) {
            $pages = array_filter(array_map('trim', explode(',', $matches[1])));
            $matched = false;

            foreach ($pages as $page) {
                if (is_page($page)) {
                    $matched = true;
                    break;
                }
            }

            if (!$matched) {
                return false;
            }
        }

        /*
         * is_single
         *
         * Один ряд:
         * is_single: calculator, services
         *
         * OR внутри условия.
         */
        if (preg_match('/^\s*\*?\s*is_single:\s*(.+)$/mi', $content, $matches)) {
            $posts = array_filter(array_map('trim', explode(',', $matches[1])));
            $matched = false;

            foreach ($posts as $post) {
                if (is_single($post)) {
                    $matched = true;
                    break;
                }
            }

            if (!$matched) {
                return false;
            }
        }

        /*
         * has_shortcode
         *
         * Один ряд:
         * has_shortcode: calculator, gallery
         *
         * OR внутри условия.
         */
        if (preg_match('/^\s*\*?\s*has_shortcode:\s*(.+)$/mi', $content, $matches)) {
            $shortcodes = array_filter(
                array_map('trim', explode(',', $matches[1]))
            );

            $post = get_post();

            if (!$post) {
                return false;
            }

            $matched = false;

            foreach ($shortcodes as $shortcode) {
                if (has_shortcode($post->post_content, $shortcode)) {
                    $matched = true;
                    break;
                }
            }

            if (!$matched) {
                return false;
            }
        }

        /*
         * admin_page
         *
         * Один ряд:
         * admin_page: test-plugin, test-settings
         *
         * Проверяем и $_GET['page'], и $hook_suffix.
         */
        if (preg_match('/^\s*\*?\s*admin_page:\s*(.+)$/mi', $content, $matches)) {
            $pages = array_filter(array_map('trim', explode(',', $matches[1])));

            $current_page = isset($_GET['page'])
                ? sanitize_key($_GET['page'])
                : '';

            $matched = false;

            foreach ($pages as $page) {
                if ($page === $current_page || $page === $admin_page) {
                    $matched = true;
                    break;
                }
            }

            if (!$matched) {
                return false;
            }
        }

        return true;
    }




    protected function get_plugin_name(): string
    {
        $content = file_get_contents($this->file);

        if ($content === false) {
            return $this->prefix;
        }

        if (preg_match('/^\s*\*\s*Plugin Name:\s*(.+)$/mi', $content, $matches)) {
            return trim($matches[1]);
        }

        return $this->prefix;
    }

    protected function get_script_variables($file)
    {
        $variables = [];

        $contents = file_get_contents($file, false, null, 0, 1000);

        if (preg_match('/\/\*!\s*@ajaxUrl\s*\*\//', $contents)) {
            $variables['ajaxUrl'] = admin_url('admin-ajax.php');
        }

        return $variables;
    }




    public function save_settings()
    {
        if (!isset($_POST[$this->prefix . '_save'])) {
            return;
        }

        if (!current_user_can('manage_options')) {
            return;
        }

        check_admin_referer($this->prefix . '_save');

        $mode = isset($_POST['mode'])
            ? sanitize_key(wp_unslash($_POST['mode']))
            : 'both';

        if (!in_array($mode, ['auto', 'manual', 'both'], true)) {
            $mode = 'both';
        }

        $duration = isset($_POST['duration'])
            ? absint(wp_unslash($_POST['duration']))
            : 600;

        $duration = max(200, min(1500, $duration));

        update_option(
            $this->prefix . '_settings',
            [
                'mode' => $mode,
                'duration' => $duration,
            ]
        );
    }

    
}