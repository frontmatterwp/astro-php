<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2861 {
public static function f2861($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t1 = $l5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$l7 = (($l1 & 0xFFFFFFFF)) >> (25 & 31);
$t2 = $l5; $t3 = $l7; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((($l4 + ((unpack('V', $__astroCompiler_M, $t4)[1]) & (($l2 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t6 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 12; $t9 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 8; $t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) - ($l6 & 1)) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l2 = ($l4 + (__mul32(((0 - $l2) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF;
$l0 = ($l2 + 4294967268) & 0xFFFFFFFF;
$t13 = $l3; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 24; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
