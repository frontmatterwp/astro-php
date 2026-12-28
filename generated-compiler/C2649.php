<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2649 {
public static function f2649($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l0 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]) + 84; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
C2642::f2642(($l0 + 12) & 0xFFFFFFFF, $l1, $l2);
break 2;
} while (false);
$t3 = $l3 + 352; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1395::f1395(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], 0, 0, $l1, $l2);
$t4 = $l4 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2642::f2642(($l0 + 24) & 0xFFFFFFFF, 6, unpack('V', $__astroCompiler_M, $t4)[1]);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
