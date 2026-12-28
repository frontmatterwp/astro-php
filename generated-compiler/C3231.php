<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3231 {
public static function f3231($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 404; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C3204::f3204($l0, $l1, $l2);
} while (false);
do {
$t2 = $l0 + 400; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
do {
$t4 = $l0 + 403; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 0);
if ($t5) { break 1; }
C3301::f3301(($l0 + 376) & 0xFFFFFFFF, $l0, $l2);
} while (false);
return;
} while (false);
C3215::f3215(($l0 + 220) & 0xFFFFFFFF, $l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
