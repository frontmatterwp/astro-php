<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4098 {
public static function f4098($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l1, 110);
C4047::f4047(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
C3553::f3553($l1, 133, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
$t3 = $l0 + 4; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
