<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5483 {
public static function f5483($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C5426::f5426($l0, 45, $l1);
C5452::f5452($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
C5472::f5472($l0, $l2);
$l3 = ($l1 + 24) & 0xFFFFFFFF;
do {
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C5472::f5472($l0, $l3);
} while (false);
do {
$t2 = $l0 + 322; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
C5861::f5861($l2, 1, $l0);
$t4 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 255);
if ($t5) { break 1; }
C5861::f5861($l3, 1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
