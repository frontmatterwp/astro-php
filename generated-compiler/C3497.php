<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3497 {
public static function f3497($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 4; $t3 = 4294967296; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
__copy($__astroCompiler_M, ($l6 + 16) & 0xFFFFFFFF, $l3, 64);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C3498::f3498(($l6 + 84) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t4 = $l6 + 84; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 2; }
$t6 = $l6 + 88; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = ((unpack('V', $__astroCompiler_M, $t6)[1]) - $l7) & 0xFFFFFFFF;
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t7 = $l6 + 92; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
C11747::f11747(($l6 + 4) & 0xFFFFFFFF, $l8, $l3);
$t8 = ($l5 === 0);
if ($t8) { continue 1; }
$t9 = C7181::f7181(($l6 + 4) & 0xFFFFFFFF);
C3499::f3499($t9, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11747::f11747(($l6 + 4) & 0xFFFFFFFF, ($l1 + $l7) & 0xFFFFFFFF, ($l2 - $l7) & 0xFFFFFFFF);
$t10 = $l6 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$__astroCompiler_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
