<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7234 {
public static function f7234($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C7235::f7235($l0);
$l3 = $t0;
$t1 = C7235::f7235($l0);
$l4 = $t1;
do {
do {
do {
$t2 = ($l1 > $l3);
if ($t2) { break 1; }
$t3 = ($l1 === $l4);
if ($t3) { break 2; }
C7236::f7236(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t9 = C7237::f7237(unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1], ($l1 - (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF);
$l1 = ($t8 + $t9) & 0xFFFFFFFF;
break 3;
} while (false);
$t10 = $l2 + 16; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 12; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 8; $t15 = 2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C11813::f11813(1195864, 43, ($l2 + 8) & 0xFFFFFFFF, 1195848, 1195800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = C7238::f7238($l0);
$l1 = $t16;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
