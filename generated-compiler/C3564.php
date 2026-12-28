<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3564 {
public static function f3564($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = (((($l1 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t0) { break 1; }
$t1 = $l0 + 298; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((ord($__astroCompiler_M[$t1])) & 1) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('P', $__astroCompiler_M, $t3)[1];
C4018::f4018($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t4 = $l0 + 292; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 548; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C3982::f3982($l2, $l0);
$t7 = $l2; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 296; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l0 + 288; $t12 = $l3; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
