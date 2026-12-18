#!/bin/sh
# Ghép landing-moissanite.html thành snippet Code Snippets: shortcode [opl_moissanite_landing].
# Trang WordPress chỉ chứa shortcode, nên WordPress không chèn <p> hay đổi && trong mã.
cd "$(dirname "$0")"
{
printf "/* Landing page Moissanite Noel 2026 / Năm mới 2027: shortcode [opl_moissanite_landing].\n * Nguồn: github.com/tnfsmith/opalina-google-ads/tree/main/website/landing-moissanite . Tắt snippet này thì trang chỉ còn trống. */\n"
printf "add_shortcode('opl_moissanite_landing', function () {\n\treturn <<<'OPLHTML'\n"
grep -v -e '^<!-- wp:html -->$' -e '^<!-- /wp:html -->$' landing-moissanite.html
printf "\nOPLHTML;\n});\n"
} > snippet-landing-moissanite.php
