<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4123 {
public static function f4123($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('P', $__astroCompiler_M, $t0)[1];
C4055::f4055(($l2 + 28) & 0xFFFFFFFF, $l1);
C4136::f4136(($l2 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 9);
if ($t2) { break 1; }
C3519::f3519(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
break 2;
} while (false);
C4118::f4118(($l2 + 8) & 0xFFFFFFFF, $l1, ($l4 & 0xFFFFFFFF), ($l2 + 44) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l3 = 17;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
