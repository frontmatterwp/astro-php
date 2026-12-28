<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3080 {
public static function f3080($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
do {
do {
$t0 = $l2 & 255;
if ($t0 === 0) { break 4; } elseif ($t0 === 1) { break 5; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 3; } else { break 1; }
} while (false);
$l3 = 0;
$t1 = $l4 + 352; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C2785::f2785($l5, unpack('V', $__astroCompiler_M, $t1)[1], 0, 0, 1);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
break 5;
} while (false);
C3091::f3091(($l5 + 32) & 0xFFFFFFFF, $l1, $l3, $l4);
$l3 = 15;
$t3 = $l5 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
break 4;
} while (false);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l5 + 56; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l5 + 48; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
C3078::f3078(($l5 + 40) & 0xFFFFFFFF, $l1, $l6, $l2, 0, ($l5 + 48) & 0xFFFFFFFF, $l4);
$t12 = $l5 + 44; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$l3 = 15;
break 3;
} while (false);
$t13 = $l5 + 48; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
C3086::f3086(unpack('V', $__astroCompiler_M, $t15)[1], $l2, ($l5 + 48) & 0xFFFFFFFF, $l2, $l4);
do {
do {
$t17 = $l5 + 48; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l2 === 0);
if ($t18) { break 1; }
$t19 = $l5 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = ((unpack('V', $__astroCompiler_M, $t19)[1]) - $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
} while (false);
$t22 = $l4 + 352; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C1105::f1105(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1], $l2, $l1);
$t25 = $l5 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$l3 = 5;
break 2;
} while (false);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l2 = unpack('V', $__astroCompiler_M, $t27)[1];
do {
$t28 = $l3 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l6 = ord($__astroCompiler_M[$t28]);
$t29 = ($l6 === 64);
if ($t29) { break 1; }
$t30 = $l3 + 20; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 48; $t32 = $l6; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l5 + 60; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 56; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 52; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 9; if ($t39 < 0 || $t39 + 2 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 49; $t41 = (ord($__astroCompiler_M[$t39]) | (ord($__astroCompiler_M[$t39 + 1]) << 8)); if ($t40 < 0 || $t40 + 2 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255);
$t42 = $l3 + 11; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 51; $t44 = ord($__astroCompiler_M[$t42]); if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
C3092::f3092(($l5 + 24) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t45 = $l5 + 28; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l5 + 24; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l3 = ord($__astroCompiler_M[$t46]);
break 2;
} while (false);
$t47 = $l4 + 352; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C2785::f2785(($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t47)[1], $l2, $l1, 1);
$l3 = 0;
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
} while (false);
$t49 = $l0; $t50 = $l3; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l0 + 4; $t52 = $l4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
