<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3706 {
public static function f3706($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l4 = 1113856;
$l3 = 0;
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
do {
do {
do {
do {
do {
$t1 = ($l3 < 15);
if ($t1) { break 1; }
$t2 = ($l3 > 536870911);
if ($t2) { break 3; }
$l7 = (1 << (((32 - (__clz32((((__divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
C1212::f1212(($l5 + 36) & 0xFFFFFFFF, $l2, 8, $l7);
do {
$t3 = $l5 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 40; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
C3739::f3739(($l5 + 8) & 0xFFFFFFFF, $l1, $l3, $l6);
do {
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l9;
if ($t8) { break 1; }
$t9 = ($l4 === 0);
if ($t9) { break 5; }
C11732::f11732($l3, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l3 === $l6);
if ($t11) { break 1; }
$t12 = C7232::f7232($l3, $l2, 8, 8);
$l7 = $t12;
C1212::f1212(($l5 + 36) & 0xFFFFFFFF, $l2, 8, $l7);
$t13 = $l5 + 44; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
} while (false);
$t14 = $l5 + 32; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l5 + 20; $t17 = ($l9 + $l8) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l3 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t18 = $l5 + 24; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 28; $t21 = (($l3 < 8)) ? $l3 : (__mul32(($l7 >> (3 & 31)), 7)); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C7231::f7231($l5, ($l5 + 20) & 0xFFFFFFFF);
do {
$t22 = $l5 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l3 === 0);
if ($t23) { break 1; }
$t24 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
__fill($__astroCompiler_M, unpack('V', $__astroCompiler_M, $t24)[1], 255, $l3);
} while (false);
$t25 = $l5 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l5 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l4 === 0);
if ($t28) { break 4; }
$t29 = $l5 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
break 5;
} while (false);
C3714::f3714($l4);
break 2;
} while (false);
C3714::f3714($l4);
$l3 = 0;
} while (false);
} while (false);
$t30 = $l0 + 8; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = $l0 + 24; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 20; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 16; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 12; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 8; $t45 = 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 4; $t47 = $l2; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
