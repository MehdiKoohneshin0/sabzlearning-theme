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

// add theme settings page
add_action("admin_menu", "add_theme_settings_page_callback");

function add_theme_settings_page_callback()
{
    add_menu_page(
        "تنظیمات قالب",
        "تنظیمات قالب",
        "manage_options",
        "theme_settings_page",
        "theme_settings_page_output_callback",
        "dashicons-admin-generic",
        50
    );
}

function theme_settings_page_output_callback()
{
?>
    <div class="container">
        <form action="options.php" method="post" id="footer-desc-text-form">
            <?php
            settings_fields("footer_setting");
            do_settings_sections("theme_settings_page");
            submit_button();
            ?>
        </form>
    </div>
<?php
}

// register setting fields and groups
add_action("admin_init", "register_settings_fields_callback");

function register_settings_fields_callback()
{
    register_setting("footer_setting", "footer_text_option");
}

// add setting section for setting api
add_action("admin_init", "add_setting_sections_callback");

function add_setting_sections_callback()
{
    add_settings_section(
        "footer_setting_section",
        "تنظیمات فوتر (add_settings_section)",
        "footer_settings_section_description_callback",
        "theme_settings_page",
    );
}

function footer_settings_section_description_callback()
{
?>
    <p>در این بخش شما میتوانید تنظیمات فوتر قالب خود را تغییر دهید.</p>
<?php
}


// add setting fields for setting api
add_action("admin_init", "add_settings_field_callback");

function add_settings_field_callback()
{
    add_settings_field(
        "footer_description_field",
        "متن توضیحات در فوتر: ",
        "footer_description_field_ouput_callback",
        "theme_settings_page",
        "footer_setting_section"
    );
}

function footer_description_field_ouput_callback()
{
?>
    <textarea name="footer_text_option"><?php echo esc_attr(get_option("footer_text_option")) ?></textarea>
<?php
}
