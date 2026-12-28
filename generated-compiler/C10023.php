<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10023 {
public static function f10023($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C10899::f10899(($l4 + 12) & 0xFFFFFFFF, $l2, $l1);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 === 4294967294);
if ($t3) { break 1; }
$t4 = $l4 + 40; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 32; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4 + 24; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l0 + 8; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
break 2;
} while (false);
$l1 = unpack('V', pack('g', (($l1 & 1) ? (__f32($l3 * $l5)) : $l5)))[1];
} while (false);
$t15 = $l0; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
