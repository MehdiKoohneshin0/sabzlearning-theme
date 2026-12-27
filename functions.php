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
    register_setting("theme_settings_header", "header_logo");
    add_settings_section("header_section", "تنظیمات هدر", "__return_false", "theme-settings-header");

    add_settings_field("header_logo_field", "لوگوی هدر", "header_logo_field_callback", "theme-settings-header", "header_section");

    // home options
    register_setting("theme_settings_home", "home_slider");
    register_setting("theme_settings_home", "home_description");
    add_settings_section("home_section", "تنظیمات صفحه اصلی", "__return_false", "theme-settings-home");

    add_settings_field("home_description_field", "محتوای صفحه اصلی", "home_description_field_callback", "theme-settings-home", "home_section");

    // footer options
    register_setting("theme_settings_footer", "footer_text_option");
    add_settings_section("footer_section", "تنظیمات فوتر", "__return_false", "theme-settings-footer");
}

// header logo field callback
function header_logo_field_callback()
{
    $logo = get_option("header_logo")
?>
    <div>
        <input type="text" name="header_logo" id="header_logo_field" value="<?php echo $logo; ?>">
        <button type="button" class="button upload-header-logo">انتخاب لوگو</button>

        <br>
        <?php if ($logo): ?>
            <img src="<?php echo $logo; ?>" style="max-width:150px;display:block;">
        <?php endif; ?>
    </div>
    <script>
        jQuery(document).ready(function($) {
            $(".upload-header-logo").click(function(e) {
                e.preventDefault();
                var logo = wp.media({
                        title: "انتخاب لوگو",
                        multipe: false
                    }).open()
                    .on("select", function() {
                        var uploadedImage = logo.state().get("selection").first().toJSON();

                        $("#header_logo_field").val(uploadedImage.url);
                    })

            })
        })
    </script>
<?php
}

// home description field callback

function home_description_field_callback()
{
    $content = get_option("home_description");

    wp_editor(
        $content,
        "home_description_field",
        array(
            "media_buttons" => true,
            "textarea_name" => "home_description",
            "textarea_rows" => 10
        )
    );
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
            if ($active_tab == "header") {
                settings_fields("theme_settings_header");
                do_settings_sections("theme-settings-header");
            }
            if ($active_tab == "home") {
                settings_fields("theme_settings_home");
                do_settings_sections("theme-settings-home");
            }
            if ($active_tab == "footer") {
                settings_fields("theme_settings_footer");
                do_settings_sections("theme-settings-footer");
            }
            submit_button();
            ?>
        </form>
    </div>
<?php
}

add_action("admin_enqueue_scripts", function ($hook) {
    if ($hook != "toplevel_page_theme-setting") {
        return;
    }

    wp_enqueue_media();
});
