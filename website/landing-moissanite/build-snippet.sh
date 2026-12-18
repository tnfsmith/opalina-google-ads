#!/bin/sh
# Ghép landing-moissanite.html + seo-geo.php thành snippet Code Snippets #20: shortcode [opl_moissanite_landing].
# Trang WordPress chỉ chứa shortcode, nên WordPress không chèn <p> hay đổi && trong mã.
cd "$(dirname "$0")"
{
printf "/* Landing page Moissanite Noel 2026 / Năm mới 2027: shortcode [opl_moissanite_landing] + SEO/GEO trang 3147.\n * Nguồn: github.com/tnfsmith/opalina-google-ads/tree/main/website/landing-moissanite . Tắt snippet này thì trang chỉ còn trống. */\n"
printf "function opl_msn_landing_html() {\n\treturn <<<'OPLHTML'\n"
grep -v -e '^<!-- wp:html -->$' -e '^<!-- /wp:html -->$' landing-moissanite.html
printf "\nOPLHTML;\n}\n\n"
printf "add_shortcode('opl_moissanite_landing', function () {\n\treturn str_replace(\n\t\tarray( '<!--OPL_PRICE_ROWS-->', '<!--OPL_UPDATED-->' ),\n\t\tarray( opl_msn_price_rows(), wp_date( 'd/m/Y' ) ),\n\t\topl_msn_landing_html()\n\t);\n});\n"
cat seo-geo.php
} > snippet-landing-moissanite.php
