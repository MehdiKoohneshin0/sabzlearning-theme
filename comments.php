<?php

// vars
$comment_args = array(
    "label_submit" => "ثبت نظر",
    "class_submit" => "bg-red-500 text-white px-4 py-2 rounded-lg cursor-pointer mr-auto block hover:opacity-50 transition-all transition-300",
    "fields" => array(
        "author" => '<div class="flex gap-4 w-full mb-2"><div class="mb-2 flex flex-col gap-2 w-full"><label for="author">نام:</label><input type="text" name="author" class="border border-gray-300 text-black outline-none focus:border-gray-700 rounded-lg px-4 py-2 transition-all transition-300" ></div>',
        "email" => '<div class="mb-2 flex flex-col gap-2 w-full"><label for="email">ایمیل:</label><input type="text" name="email" class="border border-gray-300 text-black outline-none focus:border-gray-700 rounded-lg px-4 py-2 transition-all transition-300" ></div></div>',
        "url" => '',
        "cookies" => ''
    ),
    "comment_field" => '<div class="mb-2 flex flex-col gap-2 w-full"><label for="comment">نظر شما :</label><textarea name="comment" class="border border-gray-300 text-black outline-none focus:border-gray-700 rounded-lg p-2 transition-all transition-300 min-h-50 mt-2" ></textarea></div>',
    "title_reply" => '',
    "comment_notes_before" => "",
    "logged_in_as" => "",
    "title_reply_before" => '<p class="flex justify-between items-center mb-2" id="reply-title">'
);

$comments_number =  get_comments_number();

// functions

function generate_comment_structure($comment, $args, $depth)
{

    $reply_link = get_comment_reply_link(array_merge($args, [
        "add_bellow" => "comment",
        "depth" => $depth,
        "max_depth" => $args["max_depth"]
    ]));


?>
    <div id="comment-<?php comment_ID(); ?>" class="mb-3 768:mb-6 comment-body bg-white border border-gray-200 p-3 rounded-xl relative overflow-hidden">
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-3">
                <?php echo generate_comment_author_avatar(get_comment_author()) ?>
                <div>
                    <p class="font-semibold text-black max-768:text-sm"><?php echo get_comment_author(); ?></p>
                </div>
            </div>
            <p class="p-1 text-sm font-normal">
                <span><?php echo get_comment_time(); ?> -</span>
                <span><?php echo get_comment_date('Y/m/d'); ?></span>
            </p>
        </div>

        <p class="text-black pl-11 max-768:text-sm"><?php echo get_comment_text(); ?></p>

        <div class="absolute left-1 bottom-1 z-2 bg-gray-50 hover:bg-gray-100 rounded-sm px-4 py-1">
            <?php
            echo $reply_link;
            ?>
        </div>
    </div>
<?php
}

function generate_comment_author_avatar($author_name, $size = 40, $font_size = 16)
{
    // Color palette
    $colors = [
        '193, 75, 99',
        '40, 122, 178',
        '146, 107, 16',
        '45, 115, 115',
        '122, 81, 136',
        '117, 60, 6',
        '0, 110, 40',
        '204, 70, 28',
        '50, 65, 147',
        '186, 24, 79',
    ];

    // Generate stable hash from author name for color selection
    $hash = crc32($author_name);
    $color_index = $hash % count($colors);
    $color = $colors[$color_index];
    $style_colors = sprintf('background-color: rgb(%s);', $color);

    // Extract initials from author name
    $words = preg_split('/\s+/u', trim($author_name));
    $first_initial = isset($words[0]) ? mb_substr($words[0], 0, 1) : '';
    $second_initial = isset($words[1]) ? mb_substr($words[1], 0, 1) : '';
    $initials = $first_initial . ($second_initial ? ' ' . $second_initial : '');

    return sprintf(
        '<div class="text-center flex justify-center items-center rounded-full font-extrabold tracking-tight text-white" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx;%3$s word-spacing:-2px;">
            <span>%4$s</span>
        </div>',
        intval($size),
        intval($font_size),
        esc_attr($style_colors),
        esc_html($initials ?: '؟؟')
    );
}


?>
<section id="comments">
    <div class="comments-title mb-2">
        <?php if ($comments_number) {
        ?>
            <h3><?php echo $comments_number ?> نظر ثبت شده</h3>
        <?php
        } else {
        ?> <h3>هیچ نظری برای این مقاله ثبت نشده</h3>
        <?php
        }
        ?>
    </div>
    <div id="comments-list">
        <?php
        wp_list_comments(array(
            "style" => "ol",
            "callback" => "generate_comment_structure"
        ));
        ?>
    </div>
    <div class="comments-form">
        <?php comment_form($comment_args); ?>
    </div>
</section>
<?php
