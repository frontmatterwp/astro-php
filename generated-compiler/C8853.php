<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8853 {
public static function f8853($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C8994::f8994($l3, ($l1 + 36) & 0xFFFFFFFF, $l1, ($l1 + 88) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF, ($l1 + 120) & 0xFFFFFFFF, $l2);
$l4 = 4294967294;
do {
do {
$t0 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 === 4294967294);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 28; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$l4 = $l5;
break 2;
} while (false);
$t14 = $l1 + 122; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l4 === 4294967294);
if ($t17) { break 1; }
$t18 = $l3 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 28; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 20; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
break 2;
} while (false);
C8851::f8851($l3, ($l1 + 122) & 0xFFFFFFFF, $l2);
do {
$t30 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l4 === 4294967294);
if ($t31) { break 1; }
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 12; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 4; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
break 2;
} while (false);
$l4 = 4294967294;
} while (false);
$t44 = $l0; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
