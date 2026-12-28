<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5360 {
public static function f5360($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = 0 + 1148448; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; $t3 = unpack('P', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = 0 + 1148440; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
break 2;
} while (false);
C5361::f5361(($l6 + 24) & 0xFFFFFFFF, $l4, $l2);
do {
$t7 = $l6 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) & 1;
if ($t8) { break 1; }
C5320::f5320($l5);
$t9 = $l0; $t10 = 0; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
break 2;
} while (false);
$t11 = $l6 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
C1212::f1212(($l6 + 52) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
$t12 = $l6 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l7 === 0);
if ($t13) { break 1; }
$t14 = $l6 + 60; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l6 + 56; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
C3739::f3739(($l6 + 16) & 0xFFFFFFFF, $l1, $l7, $l9);
do {
$t16 = $l6 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1;
if ($t17) { break 1; }
C5363::f5363($l6, $l5, $l7, $l9);
$t18 = $l6 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
break 3;
} while (false);
do {
$t20 = $l6 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l5 === $l9);
if ($t21) { break 1; }
$t22 = C7232::f7232($l5, $l2, $l3, 8);
$l4 = $t22;
C1212::f1212(($l6 + 52) & 0xFFFFFFFF, $l2, $l3, $l4);
$t23 = $l6 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
} while (false);
$t24 = $l6 + 48; $t25 = 0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 36; $t27 = ($l1 + $l8) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l2 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t28 = $l6 + 40; $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l6 + 44; $t31 = (($l2 < 8)) ? $l2 : (__mul32(($l4 >> (3 & 31)), 7)); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C7231::f7231(($l6 + 8) & 0xFFFFFFFF, ($l6 + 36) & 0xFFFFFFFF);
do {
$t32 = $l6 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l4 === 0);
if ($t33) { break 1; }
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
__fill($__astroCompiler_M, unpack('V', $__astroCompiler_M, $t34)[1], 255, $l4);
} while (false);
$t35 = $l6 + 44; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l6 + 36; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 3;
} while (false);
C5320::f5320($l5);
$l2 = 0;
} while (false);
$t41 = $l0 + 8; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 4; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = 0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
