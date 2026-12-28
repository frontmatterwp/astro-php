<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5796 {
public static function f5796($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = C5272::f5272(($l1 + 16) & 0xFFFFFFFF);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
$t2 = $l0; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
return;
} while (false);
__copy($__astroCompiler_M, $l0, ($l1 + 4294967248) & 0xFFFFFFFF, 48);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
