<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5558 {
public static function f5558($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 155, $l1);
do {
$l2 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = C3095::f3095($l2);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 321; $t3 = 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} while (false);
C5553::f5553($l0, $l2);
do {
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 1; }
C5431::f5431($l0, $l1);
} while (false);
$t6 = $l0 + 321; $t7 = 0; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
