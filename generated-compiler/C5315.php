<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5315 {
public static function f5315($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l6 = 1148432;
$l3 = 0;
$l4 = 0;
$l7 = 0;
break 2;
} while (false);
C5361::f5361(($l5 + 24) & 0xFFFFFFFF, $l3, $l2);
$t1 = $l5 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (((unpack('V', $__astroCompiler_M, $t1)[1]) & 1) === 0);
if ($t2) { break 2; }
$t3 = $l5 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
C1212::f1212(($l5 + 52) & 0xFFFFFFFF, $l2, 8, $l3);
$t4 = $l5 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l6 === 0);
if ($t5) { break 2; }
$t6 = $l5 + 60; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
C5362::f5362(($l5 + 16) & 0xFFFFFFFF, $l5, $l6, $l7);
do {
$t8 = $l5 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l9;
if ($t9) { break 1; }
C5363::f5363($l5, $l4, $l6, $l7);
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
break 4;
} while (false);
do {
$t12 = $l5 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l4 === $l7);
if ($t13) { break 1; }
$t14 = C7232::f7232($l4, $l2, 8, 8);
$l3 = $t14;
C1212::f1212(($l5 + 52) & 0xFFFFFFFF, $l2, 8, $l3);
$t15 = $l5 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
} while (false);
$t16 = $l5 + 48; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 36; $t19 = ($l9 + $l8) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t20 = $l5 + 40; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 44; $t23 = (($l4 < 8)) ? $l4 : (__mul32(($l3 >> (3 & 31)), 7)); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C7231::f7231(($l5 + 8) & 0xFFFFFFFF, ($l5 + 36) & 0xFFFFFFFF);
do {
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
$t26 = $l5 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
__fill($__astroCompiler_M, unpack('V', $__astroCompiler_M, $t26)[1], 255, $l3);
} while (false);
$t27 = $l5 + 44; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l5 + 40; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 36; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l6 === 0);
if ($t30) { break 3; }
$t31 = $l5 + 48; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l7 = unpack('V', $__astroCompiler_M, $t31)[1];
} while (false);
$t32 = $l0 + 24; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 20; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 16; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 12; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 8; $t41 = 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
C5320::f5320($l4);
$l3 = 0;
} while (false);
$t46 = $l0 + 8; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = 0; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
