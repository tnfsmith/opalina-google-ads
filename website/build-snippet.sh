#!/bin/sh
# Ghép CSS + JS thành nội dung snippet #19 (Code Snippets, phạm vi "Run snippet everywhere").
cd "$(dirname "$0")"
{
printf "/* Header + footer theo mùa, nút nhạc nền cạnh logo cho trang Quà Noel (2964) và Quà Tết (2969).\n * Nguồn: github.com/tnfsmith/opalina-google-ads/tree/main/website . Tắt snippet này để trả lại như cũ. */\n"
printf "add_action('wp_head', function () {\n\tif ( ! is_page( array( 2964, 2969, 3147 ) ) ) {\n\t\treturn;\n\t}\n\techo '<style id=\"opl-seasonal-header-footer\">';\n\techo <<<'CSS'\n"
cat header-footer-noel-tet.css
printf "CSS;\n\techo '</style>';\n}, 99);\n\n"
printf "add_action('wp_footer', function () {\n\tif ( ! is_page( array( 2964, 2969, 3147 ) ) ) {\n\t\treturn;\n\t}\n\techo '<script id=\"opl-seasonal-music\" data-no-optimize=\"1\" data-no-defer=\"1\" data-cfasync=\"false\">';\n\techo <<<'JS'\n"
cat seasonal-music.js
printf "JS;\n\techo '</script>';\n}, 99);\n"
} > snippet-header-footer-noel-tet.php
