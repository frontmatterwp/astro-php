<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7796 {
public static function f7796($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0.0;
$l4 = 0.0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } else { break 4; }
} while (false);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 1);
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5) { break 2; }
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('g', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('g', $__astroCompiler_M, $t9)[1];
$t10 = C7522::f7522(4);
$l1 = $t10;
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = C11685::f11685($l4, $l3);
$t16 = $l1; $t17 = $t15; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
return;
} while (false);
$t18 = $l0; $t19 = 1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C11685::f11685(unpack('g', $__astroCompiler_M, $t20)[1], unpack('g', $__astroCompiler_M, $t21)[1]);
$t23 = $l0 + 4; $t24 = $t22; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
__stb($__astroCompiler_M, $t23, pack('g', $t24));
return;
} while (false);
$t25 = $l0; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
