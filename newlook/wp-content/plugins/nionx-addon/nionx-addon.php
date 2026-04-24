<?php

/**
 * Plugin Name: Nionx Theme Addon
 * Description: Required plugin for Nionx Theme.
 * Plugin URI:  https://bracketweb.com/
 * Version:     1.0
 * Author:      Layerdrops
 * Author URI:  https://bracketweb.com/
 * Text Domain: nionx-addon
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

require_once __DIR__ . '/vendor/autoload.php';


/**
 * Main Nionx Theme Addon Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */
final class Nionx_Addon_Extension
{

    /**
     * Plugin Version
     *
     * @since 1.0.0
     *
     * @var string The plugin version.
     */
    const VERSION = '1.0.0';

    /**
     * Minimum Elementor Version
     *
     * @since 1.0.0
     *
     * @var string Minimum Elementor version required to run the plugin.
     */
    const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

    /**
     * Minimum PHP Version
     *
     * @since 1.0.0
     *
     * @var string Minimum PHP version required to run the plugin.
     */
    const MINIMUM_PHP_VERSION = '7.0';

    /**
     * Instance
     *
     * @since 1.0.0
     *
     * @access private
     * @static
     *
     * @var Nionx_Addon_Extension The single instance of the class.
     */
    private static $_instance = null;

    /**
     * Instance
     *
     * Ensures only one instance of the class is loaded or can be loaded.
     *
     * @since 1.0.0
     *
     * @access public
     * @static
     *
     * @return Nionx_Addon_Extension An instance of the class.
     */
    public static function instance()
    {

        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function __construct()
    {
        $this->define_constants();
        $this->theme_fallback();

        add_action('plugins_loaded', [$this, 'on_plugins_loaded']);
    }

    /**
     * Define the required plugin constants
     *
     * @return void
     */
    public function define_constants()
    {
        define('NIONX_ADDON_VERSION', self::VERSION);
        define('NIONX_ADDON_FILE', __FILE__);
        define('NIONX_ADDON_PATH', __DIR__);
        define('NIONX_ADDON_URL', plugins_url('', NIONX_ADDON_FILE));
        define('NIONX_ADDON_ASSETS', NIONX_ADDON_URL . '/assets');
    }

    /**
     * register fallback theme functions
     *
     * @return void
     */
    public function theme_fallback()
    {

        include NIONX_ADDON_PATH . '/common/functions.php';

        nionx_get_common_function('theme-functions.php');
    }

    /**
     * Load Textdomain
     *
     * Load plugin localization files.
     *
     * Fired by `init` action hook.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function i18n()
    {

        load_plugin_textdomain('nionx-addon', false, NIONX_ADDON_PATH . '/languages');
    }

    /**
     * On Plugins Loaded
     *
     * Checks if Elementor has loaded, and performs some compatibility checks.
     * If All checks pass, inits the plugin.
     *
     * Fired by `plugins_loaded` action hook.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function on_plugins_loaded()
    {
        new Layerdrops\Nionx\Assets();
        new Layerdrops\Nionx\PostTypes();
        new Layerdrops\Nionx\Utility();
        new Layerdrops\Nionx\Megamenu();
        new Layerdrops\Nionx\Customizer();
        new Layerdrops\Nionx\Frontend\Shortcodes();


        if (is_admin()) {
            new Layerdrops\Nionx\Admin();
        }

        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts']);
        add_action('customize_controls_enqueue_scripts', [$this, 'customize_controls_scripts']);


        if ($this->is_compatible()) {
            add_action('elementor/init', [$this, 'init']);
        }
    }

    public function customize_controls_scripts()
    {
        wp_enqueue_script('select2');
        wp_enqueue_script('nionx-addon-customizer');
    }

    public function admin_enqueue_scripts()
    {
        wp_enqueue_style('select2');
        wp_enqueue_style('nionx-addon-admin-style');
    }

    public function enqueue_scripts()
    {
        wp_enqueue_style('animate');
        wp_enqueue_style('custom-animate');
        wp_enqueue_style('bootstrap-select');
        wp_enqueue_style('bxslider');
        wp_enqueue_style('jarallax');
        wp_enqueue_style('jquery-magnific-popup');
        wp_enqueue_style('odometer');
        wp_enqueue_style('owl-carousel');
        wp_enqueue_style('owl-theme');
        wp_enqueue_style('reey-font');
        wp_enqueue_style('nionx-dmsans-font');
        wp_enqueue_style('swiper');
        wp_enqueue_style('timepicker');
        wp_enqueue_style('tiny-slider');
        wp_enqueue_style('jquery-ui');
        wp_enqueue_style('nionx-icon-2');
        wp_enqueue_style('nionx-addon-style');

        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_script('bootstrap-select');
        wp_enqueue_script('jquery-bxslider');
        wp_enqueue_script('countdown');
        wp_enqueue_script('jarallax');
        wp_enqueue_script('jquery-ajaxchimp');
        wp_enqueue_script('jquery-appear');
        wp_enqueue_script('jquery-magnific-popup');
        wp_enqueue_script('odometer');
        wp_enqueue_script('owl-carousel');
        wp_enqueue_script('jquery-circle-progress');
        wp_enqueue_script('swiper');
        wp_enqueue_script('wow');
        wp_enqueue_script('sharer');
        wp_enqueue_script('timepicker');
        wp_enqueue_script('tiny-slider');
        wp_enqueue_script('circletype');
        wp_enqueue_script('circleletter');
        wp_enqueue_script('nionx-addon-script');

        wp_localize_script('nionx-addon-script', 'nionx_login_object', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'login_redirect_url' =>  !empty(get_theme_mod('login_redirect_url')) ? get_theme_mod('login_redirect_url') : esc_url(home_url('/')),
            'registration_redirect_url' =>  !empty(get_theme_mod('registration_redirect_url')) ? get_theme_mod('registration_redirect_url') : esc_url(home_url('/')),
            'message' => wp_kses(__('<strong>Error:</strong>Please use valid userName or password', 'nionx-addon'), 'nionx-addon'),
            'check_login'                => is_user_logged_in() ? 'yes' : 'no',
            'str_login'                    => esc_html__('Please login to add favorite!', 'nionx-addon'),
        ));
    }

    /**
     * Compatibility Checks
     *
     * Checks if the installed version of Elementor meets the plugin's minimum requirement.
     * Checks if the installed PHP version meets the plugin's minimum requirement.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function is_compatible()
    {

        // Check if Elementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
            return false;
        }

        // Check for required Elementor version
        if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return false;
        }

        // Check for required PHP version
        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
            return false;
        }

        return true;
    }

    /**
     * Initialize the plugin
     *
     * Load the plugin only after Elementor (and other plugins) are loaded.
     * Load the files required to run the plugin.
     *
     * Fired by `plugins_loaded` action hook.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function init()
    {

        $this->i18n();



        // register category
        add_action('elementor/elements/categories_registered', [$this, 'add_elementor_widget_categories']);
        // load icons
        add_filter('elementor/icons_manager/additional_tabs', array($this, 'add_elementor_custom_icons'));

        // Add Plugin actions
        add_action('elementor/widgets/register', [$this, 'init_widgets']);
    }

    /**
     * Init Widgets
     *
     * Include widgets files and register them
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function init_widgets()
    {

        // Register widget
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Header());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\MainSlider());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Banner());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Service());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\About());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Pricing());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Sponsors());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\CallToAction());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\SidebarNavmenu());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\SidebarCallToAction());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Process());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Team());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Testimonials());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Gallery());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Faq());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Features());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\IconBox());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Blog());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Funfact());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Shop());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\SearchBox());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\HomeShowCase());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Benefit());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Certificate());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Login());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\ErrorPage());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\GoogleMaps());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Subscribe());

        if (function_exists('wpcf7')) {
            \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\ContactForm());
        }

        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\Shape());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\FooterTop());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\FooterNavMenu());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\FooterContact());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\FooterSubscribe());
        \Elementor\Plugin::instance()->widgets_manager->register(new Layerdrops\Nionx\Widgets\FooterCopyright());
    }

    public function add_elementor_widget_categories($elements_manager)
    {

        $elements_manager->add_category(
            'nionx-category',
            [
                'title' => __('Nionx Addon', 'nionx-addon'),
                'icon' => 'fa fa-plug',
            ]
        );
    }

    public function add_elementor_custom_icons($array)
    {

        return array(
            'nionx' => array(
                'name'          => 'nionx',
                'label'         => 'Nionx Icons',
                'url'           => '',
                'enqueue'       => array(
                    NIONX_ADDON_URL . '/assets/vendors/nionx-icons/style.css',
                ),
                'prefix'        => '',
                'displayPrefix' => '',
                'labelIcon'     => 'icon-dairy-products',
                'ver'           => '1.1',
                'fetchJson'     => NIONX_ADDON_URL . '/assets/vendors/nionx-icons/nionx-icons.json',
                'native'        => 1,
            ),
        );
    }


    /**
     * Admin notice
     *
     * Warning when the site doesn't have Elementor installed or activated.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function admin_notice_missing_main_plugin()
    {

        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor */
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'nionx-addon'),
            '<strong>' . esc_html__('Nionx Theme Addon', 'nionx-addon') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'nionx-addon') . '</strong>'
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    /**
     * Admin notice
     *
     * Warning when the site doesn't have a minimum required Elementor version.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function admin_notice_minimum_elementor_version()
    {

        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'nionx-addon'),
            '<strong>' . esc_html__('Nionx Theme Addon', 'nionx-addon') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'nionx-addon') . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    /**
     * Admin notice
     *
     * Warning when the site doesn't have a minimum required PHP version.
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function admin_notice_minimum_php_version()
    {

        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            /* translators: 1: Plugin name 2: PHP 3: Required PHP version */
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'nionx-addon'),
            '<strong>' . esc_html__('Nionx Theme Addon', 'nionx-addon') . '</strong>',
            '<strong>' . esc_html__('PHP', 'nionx-addon') . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }
}

Nionx_Addon_Extension::instance();
