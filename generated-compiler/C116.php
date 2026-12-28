<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C116 {
public static function f116($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
C56::f56(($l3 + 8) & 0xFFFFFFFF, 0, 1, 1);
$t0 = $l3 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 20; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
C11803::f11803(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 1083544, 3);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C89::f89(($l3 + 100) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t5 = $l3 + 100; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 1);
if ($t6) { break 2; }
$t7 = $l3 + 104; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ((unpack('V', $__astroCompiler_M, $t7)[1]) - $l4) & 0xFFFFFFFF;
$l6 = ($l1 + $l4) & 0xFFFFFFFF;
$t8 = $l3 + 108; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
C117::f117(($l3 + 20) & 0xFFFFFFFF, $l6, $l5);
C117::f117(($l3 + 20) & 0xFFFFFFFF, 1083547, 2);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C117::f117(($l3 + 20) & 0xFFFFFFFF, ($l1 + $l4) & 0xFFFFFFFF, ($l2 - $l4) & 0xFFFFFFFF);
$t9 = $l3 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 20; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
