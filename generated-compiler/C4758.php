<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4758 {
public static function f4758($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 11; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2;
if ($t3) { break 1; }
$t4 = $l3 + 12; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
break 2;
} while (false);
C4827::f4827(($l3 + 12) & 0xFFFFFFFF, $l1, ($l2 + 4294967295) & 0xFFFFFFFF);
} while (false);
do {
do {
$t6 = C6166::f6166($l0);
$t7 = $t6;
if ($t7) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 4294967295);
if ($t9) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t10 = $l3 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = ((unpack('V', $__astroCompiler_M, $t10)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = (int)(($l2 === 0));
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$t13 = $l5 + 14; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ord($__astroCompiler_M[$t13]);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t14 = ($l6 === 0);
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 36; $t18 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 24; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 32; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 40; $t26 = ($l3 + 11) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C4746::f4746($l1, $l5, $l2);
$l2 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l2, 123);
do {
do {
$t27 = $l4;
if ($t27) { break 1; }
C4749::f4749($l1);
do {
$t28 = $l1 + 217; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ord($__astroCompiler_M[$t28]);
if ($t29) { break 1; }
$t30 = $l1 + 392; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l1 + 392; $t32 = ((unpack('V', $__astroCompiler_M, $t30)[1]) + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
} while (false);
C4818::f4818(($l3 + 24) & 0xFFFFFFFF, $l1);
do {
$t33 = $l1 + 217; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ord($__astroCompiler_M[$t33]);
if ($t34) { break 1; }
$t35 = $l1 + 392; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l1 + 392; $t37 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + 4294967295) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
C4745::f4745($l1);
break 2;
} while (false);
C4818::f4818(($l3 + 24) & 0xFFFFFFFF, $l1);
} while (false);
C4747::f4747($l2, 125);
$t38 = $l1 + 400; $t39 = 0; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
