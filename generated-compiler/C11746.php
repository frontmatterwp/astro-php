<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11746 {
public static function f11746($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
do {
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = (__s32($l5) < __s32(0));
if ($t0) { break 1; }
C73::f73();
$l4 = 1;
$t1 = C69::f69($l5, 1);
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
do {
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
__copy($__astroCompiler_M, $l6, $l1, $l2);
} while (false);
do {
do {
$t5 = ($l2 < 8);
if ($t5) { break 1; }
C11817::f11817(($l3 + 8) & 0xFFFFFFFF, 0, $l1, $l2);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (((unpack('V', $__astroCompiler_M, $t6)[1]) & 1) === 0);
if ($t7) { break 3; }
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
break 2;
} while (false);
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 1;
$t11 = ($l2 === 1);
if ($t11) { break 2; }
$t12 = $l1 + 1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 1; }
$l4 = 2;
$t14 = ($l2 === 2);
if ($t14) { break 2; }
$t15 = $l1 + 2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 0);
if ($t16) { break 1; }
$l4 = 3;
$t17 = ($l2 === 3);
if ($t17) { break 2; }
$t18 = $l1 + 3; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 0);
if ($t19) { break 1; }
$l4 = 4;
$t20 = ($l2 === 4);
if ($t20) { break 2; }
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 0);
if ($t22) { break 1; }
$l4 = 5;
$t23 = ($l2 === 5);
if ($t23) { break 2; }
$t24 = $l1 + 5; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 0);
if ($t25) { break 1; }
$l4 = 6;
$t26 = ($l2 === 6);
if ($t26) { break 2; }
$t27 = $l1 + 6; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ord($__astroCompiler_M[$t27]);
if ($t28) { break 2; }
} while (false);
$t29 = $l0 + 12; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 8; $t32 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 2;
} while (false);
$t37 = $l3 + 28; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 24; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 20; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C11734::f11734($l3, ($l3 + 20) & 0xFFFFFFFF);
$t43 = $l3; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 4; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l0; $t47 = 4294967295; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11727::f11727($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
