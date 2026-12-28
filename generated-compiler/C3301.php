<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3301 {
public static function f3301($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C2875::f2875(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
do {
$t0 = $l3 + 41; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = ($l0 === 2);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 33);
$t2 = $l3 + 77; $t3 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l3 + 42; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 78; $t6 = (ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8)); if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$t7 = $l2 + 352; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
C1153::f1153(($l3 + 8) & 0xFFFFFFFF, $l0, ($l3 + 44) & 0xFFFFFFFF);
$t8 = C2780::f2780($l0, 0, 0, 0, ($l3 + 8) & 0xFFFFFFFF);
C2642::f2642(($l2 + 180) & 0xFFFFFFFF, 32, $t8);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
