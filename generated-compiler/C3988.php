<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3988 {
public static function f3988($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = C3866::f3866(($l1 + 48) & 0xFFFFFFFF);
$t1 = (($t0 & 16776961) === 2171649);
if ($t1) { break 1; }
$t2 = C3983::f3983($l1);
C3984::f3984($l0, $l1, $t2);
return;
} while (false);
$t3 = C3989::f3989($l1);
$t4 = $l1 + 72; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l2 = ((unpack('P', $__astroCompiler_M, $t4)[1]) & -256) | 3;
$t5 = $l1 + 72; $t6 = $l2; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l1 + 64; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 56; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 48; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = (unpack('V', $__astroCompiler_M, $t9)[1]) | (((((unpack('V', $__astroCompiler_M, $t10)[1]) - (unpack('V', $__astroCompiler_M, $t11)[1])) & 0xFFFFFFFF)) << (32 & 63));
$t12 = $l1 + 64; $t13 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0; $t15 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
C3987::f3987(($l1 + 176) & 0xFFFFFFFF, $l3, $l2);
$t16 = $l1 + 72; $t17 = 0; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l1 + 64; $t19 = 0; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
