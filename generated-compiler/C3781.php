<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3781 {
public static function f3781($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3774::f3774(($l4 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2);
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 216; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C3793::f3793(($l4 + 16) & 0xFFFFFFFF, (($l6 > 16)) ? $l6 : 16, unpack('V', $__astroCompiler_M, $t2)[1]);
do {
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ((((unpack('V', $__astroCompiler_M, $t3)[1]) - $l6) & 0xFFFFFFFF) >= $l2);
if ($t5) { break 1; }
C7213::f7213(($l4 + 16) & 0xFFFFFFFF, $l2);
$t6 = $l4 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
__copy($__astroCompiler_M, $l6, $l5, $l2);
} while (false);
$t8 = $l4 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 20; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 24; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 40; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 16; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 32; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
C4470::f4470($l4, $l1, ($l4 + 32) & 0xFFFFFFFF, $l3);
$t17 = $l4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
