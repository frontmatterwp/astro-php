<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10509 {
public static function f10509($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C9793::f9793($l2, $l4, 4, 24);
$l5 = __mul32($l4, 24);
$l6 = ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l7 = ((($l2 + 8) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
$l1 = 0;
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('V', $__astroCompiler_M, $t3)[1];
$l10 = $l9;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l10 === 0);
if ($t4) { break 2; }
$t5 = ($l5 === $l1);
if ($t5) { break 2; }
do {
do {
do {
do {
$l11 = ($l3 + $l1) & 0xFFFFFFFF;
$t6 = $l11; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l12 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ((__s32($l12) < __s32(0))) ? ($l12 ^ 2147483648) : 2;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 3; } else { break 1; }
} while (false);
C11742::f11742($l6, ($l11 + 4) & 0xFFFFFFFF);
$t8 = $l2 + 8; $t9 = 2147483648; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 3;
} while (false);
C11742::f11742($l6, ($l11 + 4) & 0xFFFFFFFF);
$t10 = $l2 + 8; $t11 = 2147483649; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
C11742::f11742(($l2 + 8) & 0xFFFFFFFF, $l11);
C11742::f11742($l7, ($l11 + 12) & 0xFFFFFFFF);
} while (false);
$l11 = ($l8 + $l1) & 0xFFFFFFFF;
$t12 = $l2 + 24; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l11 + 16; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l11 + 8; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l11; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l0 + 8; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 4; $t24 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
