<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11590 {
public static function f11590($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 16; $t1 = 0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l1 + 8; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
C11634::f11634($l1, ($l1 + 8) & 0xFFFFFFFF, 16);
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = ((((ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8))) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l1 + 2; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 30; $t8 = (ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8)); if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
C11813::f11813(1235556, 30, ($l1 + 30) & 0xFFFFFFFF, 1235540, 1235588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
