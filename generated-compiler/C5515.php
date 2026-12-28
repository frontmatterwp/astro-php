<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5515 {
public static function f5515($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 26, $l1);
do {
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C6174::f6174(ord($__astroCompiler_M[$t0]));
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 321; $t4 = 3; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
} while (false);
C5572::f5572($l0, ($l1 + 8) & 0xFFFFFFFF);
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t5 = $l0 + 322; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 1);
if ($t6) { break 1; }
C5864::f5864($l1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
