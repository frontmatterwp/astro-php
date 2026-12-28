<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7375 {
public static function f7375($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C7376::f7376(($l4 + 16) & 0xFFFFFFFF, ($l4 + 31) & 0xFFFFFFFF, $l2);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 80; $t3 = 0; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = $l4 + 72; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l4 + 64; $t7 = 0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 56; $t9 = 0; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
do {
$t10 = ($l5 === 0);
if ($t10) { break 1; }
__copy($__astroCompiler_M, (($l4 + 56) & 0xFFFFFFFF) | 1, $l6, $l5);
} while (false);
C7377::f7377(($l4 + 8) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF);
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C11508::f11508(($l4 + 84) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], $l3);
$t13 = $l4 + 92; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$l5 = (ord($__astroCompiler_M[$t13]) | (ord($__astroCompiler_M[$t13 + 1]) << 8));
$t14 = $l4 + 84; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 88; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C7378::f7378($l1, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 2 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
