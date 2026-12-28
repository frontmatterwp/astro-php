<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3215 {
public static function f3215($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C2875::f2875(($l3 + 44) & 0xFFFFFFFF, ($l0 + 156) & 0xFFFFFFFF, $l2);
do {
$t0 = $l3 + 77; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, 36);
do {
$t2 = $l0 + 152; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 2);
if ($t3) { break 1; }
$t4 = $l2 + 192; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C7115::f7115(unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = $l2 + 352; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C3150::f3150(($l2 + 104) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t7)[1]);
break 2;
} while (false);
$t8 = $l2 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
C1153::f1153(($l3 + 44) & 0xFFFFFFFF, $l0, ($l3 + 8) & 0xFFFFFFFF);
$t9 = C2780::f2780($l0, 0, 0, 0, ($l3 + 44) & 0xFFFFFFFF);
C2642::f2642(($l2 + 180) & 0xFFFFFFFF, 32, $t9);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
