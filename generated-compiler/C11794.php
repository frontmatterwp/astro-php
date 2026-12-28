<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11794 {
public static function f11794($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 1;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l8 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l8 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = (__indirect($l9, 'I32,I32,I32->I32'))($l7, $l1, $l2);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
$t5 = $l0 + 10; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (ord($__astroCompiler_M[$t5])) & 128;
if ($t6) { break 1; }
$l6 = 1;
$t7 = (__indirect($l9, 'I32,I32,I32->I32'))($l7, 1257881, 1);
$t8 = $t7;
if ($t8) { break 3; }
$t9 = $l4 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (__indirect(unpack('V', $__astroCompiler_M, $t9)[1], 'I32,I32->I32'))($l3, $l0);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = (__indirect($l9, 'I32,I32,I32->I32'))($l7, 1257882, 2);
$t13 = $t12;
if ($t13) { break 2; }
$l6 = 1;
$t14 = $l5 + 15; $t15 = 1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l5 + 4; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 20; $t21 = 1258008; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l5 + 24; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l5 + 8; $t26 = ($l5 + 15) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 16; $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (__indirect(unpack('V', $__astroCompiler_M, $t29)[1], 'I32,I32->I32'))($l3, ($l5 + 16) & 0xFFFFFFFF);
$t31 = $t30;
if ($t31) { break 2; }
$t32 = $l5 + 16; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = (unpack('V', $__astroCompiler_M, $t33)[1]) + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = (__indirect(unpack('V', $__astroCompiler_M, $t34)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t32)[1], 1257878, 2);
$t36 = $t35;
if ($t36) { break 2; }
} while (false);
do {
$t37 = $l2;
if ($t37) { break 1; }
$t38 = $l0 + 10; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = (ord($__astroCompiler_M[$t38])) & 128;
if ($t39) { break 1; }
$l6 = 1;
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = (unpack('V', $__astroCompiler_M, $t41)[1]) + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = (__indirect(unpack('V', $__astroCompiler_M, $t42)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t40)[1], 1257884, 1);
$t44 = $t43;
if ($t44) { break 2; }
} while (false);
$t45 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = (unpack('V', $__astroCompiler_M, $t46)[1]) + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (__indirect(unpack('V', $__astroCompiler_M, $t47)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t45)[1], 1257880, 1);
$l6 = $t48;
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
