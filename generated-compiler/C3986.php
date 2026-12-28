<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3986 {
public static function f3986($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l2) < __s32(0))) ? ($l2 ^ 2147483648) : 2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C3996::f3996(($l0 + 152) & 0xFFFFFFFF);
break 3;
} while (false);
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C3997::f3997(($l0 + 152) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
break 2;
} while (false);
C3763::f3763(($l0 + 152) & 0xFFFFFFFF);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 160; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 152; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
} while (false);
do {
$t9 = $l1 + 32; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ($l2 >= (unpack('V', $__astroCompiler_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l0 + 36; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 72; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l1; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 64; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l1 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 56; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 36; if ($t23 < 0 || $t23 + 2 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 206; $t25 = (ord($__astroCompiler_M[$t23]) | (ord($__astroCompiler_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
