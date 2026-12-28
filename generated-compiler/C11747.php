<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11747 {
public static function f11747($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 10; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 !== 4294967295);
if ($t4) { break 6; }
$l6 = 0;
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t5 = (__s32($l5) < __s32(0));
if ($t5) { break 4; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l5;
if ($t7) { break 2; }
$l8 = 1;
break 3;
} while (false);
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = (__s32($l4) < __s32(1));
if ($t9) { break 1; }
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C70::f70(unpack('V', $__astroCompiler_M, $t10)[1], $l4, 1);
} while (false);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 8;
} while (false);
C73::f73();
$l6 = 1;
$t15 = C69::f69($l5, 1);
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 2; }
} while (false);
$l6 = 0;
$t17 = $l3 + 12; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 8; $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
$t23 = ($l4 <= $l5);
if ($t23) { break 1; }
C11726::f11726(($l3 + 4) & 0xFFFFFFFF, 0, $l4);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = unpack('V', $__astroCompiler_M, $t25)[1];
} while (false);
do {
$t26 = ($l4 === 0);
if ($t26) { break 1; }
__copy($__astroCompiler_M, ($l8 + $l6) & 0xFFFFFFFF, $l7, $l4);
} while (false);
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
$t27 = $l0 + 8; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l0; $t31 = $l9; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 12; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = ($l9 & 0xFFFFFFFF);
$t34 = ($l5 === 4294967295);
if ($t34) { break 2; }
break 3;
} while (false);
C11727::f11727($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t35 = $l4;
if ($t35) { break 1; }
$t36 = $l0; $t37 = 4294967296; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$l5 = 0;
$l4 = 0;
break 2;
} while (false);
$t38 = $l0 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
C73::f73();
$t39 = C69::f69($l4, 1);
$l5 = $t39;
$t40 = ($l5 === 0);
if ($t40) { break 2; }
do {
$t41 = ($l4 === 0);
if ($t41) { break 1; }
__copy($__astroCompiler_M, $l5, $l8, $l4);
} while (false);
$t42 = $l0 + 4; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l5 = $l4;
$t46 = ($l4 === 4294967295);
if ($t46) { break 3; }
} while (false);
do {
$t47 = ($l2 <= (($l5 - $l4) & 0xFFFFFFFF));
if ($t47) { break 1; }
C11726::f11726($l0, $l4, $l2);
$t48 = $l0 + 8; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
} while (false);
do {
$t49 = ($l2 === 0);
if ($t49) { break 1; }
$t50 = $l0 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t50)[1]) + $l4) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
break 3;
} while (false);
C11727::f11727(1, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1253437, 40, 1253480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l0 + 8; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
