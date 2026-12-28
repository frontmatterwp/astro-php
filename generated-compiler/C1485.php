<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1485 {
public static function f1485($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1486::f1486(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 81; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l2 + 12) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, 36);
break 2;
} while (false);
do {
$t2 = $l1 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l4 === (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 32; $t7 = ($l4 + 32) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 40; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 48; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l6 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 56; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 48; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1487::f1487(($l2 + 84) & 0xFFFFFFFF, $l5, ($l4 + 16) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = $l2 + 84; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l4 === 4294967295);
if ($t18) { break 1; }
$t19 = $l2 + 88; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('P', $__astroCompiler_M, $t19)[1];
C1488::f1488($l1);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l4 = ($l7 & 0xFFFFFFFF);
$t22 = $l1 + 4; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 12; $t27 = ($l4 + (__mul32((((__shru64($l7, 32)) & 0xFFFFFFFF)), 36))) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
continue 3;
} while (false);
C1486::f1486(($l2 + 12) & 0xFFFFFFFF, $l3);
} while (false);
do {
$t28 = $l2 + 45; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 2);
if ($t29) { break 1; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ($l4 !== (unpack('V', $__astroCompiler_M, $t31)[1]));
if ($t32) { break 1; }
do {
do {
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = unpack('V', $__astroCompiler_M, $t33)[1];
if ($t34) { break 1; }
$l5 = 1;
break 2;
} while (false);
$t35 = $l1 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = ((__divu((((unpack('V', $__astroCompiler_M, $t35)[1]) - (unpack('V', $__astroCompiler_M, $t36)[1])) & 0xFFFFFFFF), 36)) + 1) & 0xFFFFFFFF;
} while (false);
do {
do {
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = unpack('V', $__astroCompiler_M, $t37)[1];
if ($t38) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t39 = $l1 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = __divu((((unpack('V', $__astroCompiler_M, $t39)[1]) - (unpack('V', $__astroCompiler_M, $t40)[1])) & 0xFFFFFFFF), 36);
} while (false);
C1479::f1479($l0, ($l5 + $l6) & 0xFFFFFFFF);
} while (false);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t41)[1]) + (__mul32($l4, 36))) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF, 36);
$t42 = $l0 + 8; $t43 = ($l4 + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1488::f1488($l1);
C1488::f1488($l3);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
