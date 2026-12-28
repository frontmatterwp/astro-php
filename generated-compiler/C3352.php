<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3352 {
public static function f3352($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
$t0 = $l1 + 37; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 > $l6);
if ($t5) { break 1; }
$l7 = ($l1 + 20) & 0xFFFFFFFF;
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l8 = ord($__astroCompiler_M[$t6]);
$l9 = ((($l7 + $l8) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l5 < $l10);
if ($t8) { break 3; }
$t9 = $l9; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
C91::f91(($l2 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t9]), ($l4 + $l10) & 0xFFFFFFFF, ($l5 - $l10) & 0xFFFFFFFF);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) !== 1);
if ($t11) { break 2; }
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l10 = ((($l10 + (unpack('V', $__astroCompiler_M, $t12)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t13 = $l1 + 12; $t14 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = ($l10 < $l8);
if ($t15) { continue 1; }
$t16 = ($l10 > $l6);
if ($t16) { continue 1; }
$l11 = ($l10 - $l8) & 0xFFFFFFFF;
$t17 = C11702::f11702(($l4 + $l11) & 0xFFFFFFFF, $l7, $l8);
$t18 = $t17;
if ($t18) { continue 1; }
break;
}
$t19 = $l1 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l1 + 28; $t21 = $l10; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l3 = ($l4 + $l5) & 0xFFFFFFFF;
$l10 = ($l11 - $l5) & 0xFFFFFFFF;
break 3;
} while (false);
$t22 = $l1 + 12; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$t24 = $l1 + 37; $t25 = 1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
do {
do {
$t26 = $l1 + 36; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) !== 1);
if ($t27) { break 1; }
$t28 = $l1 + 32; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l5 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l1 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
break 2;
} while (false);
$t30 = $l1 + 32; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l5 === $l1);
if ($t32) { break 2; }
} while (false);
$l3 = ($l4 + $l1) & 0xFFFFFFFF;
$l10 = ($l5 - $l1) & 0xFFFFFFFF;
} while (false);
$t33 = $l0 + 4; $t34 = $l10; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
