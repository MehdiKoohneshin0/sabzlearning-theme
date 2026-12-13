<?php

define('THEME_DIR', get_template_directory_uri());

add_action('after_setup_theme', 'add_theme_support_function');
function add_theme_support_function()
{
    add_theme_support('post-thumbnails');
    add_theme_support('widgets');
}

add_action('after_setup_theme', 'register_my_menu');
function register_my_menu()
{
    register_nav_menus(array('primary' => 'منوی اصلی', 'megamenu' => 'منوی محصولات'));
}


// register options for setting api
add_action("admin_init", "register_setting_options_callback");

function register_setting_options_callback()
{
    // header options
    register_setting("theme_settings", "header-logo");
    add_settings_section("header_section", "تنظیمات هدر", "__return_false", "theme-settings-header");

    // home options
    register_setting("theme_settings", "home_slider");
    add_settings_section("home_section", "تنظیمات صفحه اصلی", "__return_false", "theme-settings-home");

    // footer options
    register_setting("theme_settings", "footer_text_option");
    add_settings_section("footer_section", "تنظیمات فوتر", "__return_false", "theme-settings-footer");
}



// add theme settings page
add_action("admin_menu", "add_theme_settings_page_callback");

function add_theme_settings_page_callback()
{
    add_menu_page(
        "تنظیمات قالب",
        "تنظیمات قالب",
        "manage_options",
        "theme-setting",
        "theme_settings_page_output_callback",
        "dashicons-admin-generic",
        50
    );
}

function theme_settings_page_output_callback()
{
    $active_tab = isset($_GET['tab']) ? $_GET['tab'] : "header";
?>
    <div class="wrapper">
        <h1>تنظیمات قالب</h1>
        <h2 class="nav-tab-wrapper">
            <a href="?page=theme-setting&tab=header" class="nav-tab <?php echo $active_tab == "header" ? "nav-tab-active" : ""  ?>">هدر</a>
            <a href="?page=theme-setting&tab=home" class="nav-tab <?php echo $active_tab == "home" ? "nav-tab-active" : ""  ?>">صفحه اصلی</a>
            <a href="?page=theme-setting&tab=footer" class="nav-tab <?php echo $active_tab == "footer" ? "nav-tab-active" : ""  ?>">فوتر</a>
        </h2>

        <form action="options.php" method="post">
            <?php
            settings_fields("theme_settings");
            if ($active_tab == "header") {
                do_settings_sections("theme-settings-header");
            }
            if ($active_tab == "home") {
                do_settings_sections("theme-settings-home");
            }
            if ($active_tab == "footer") {
                do_settings_sections("theme-settings-footer");
            }
            submit_button();
            ?>
        </form>
    </div>
<?php
}
