<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C885 {
public static function f885($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C86::f86(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 46);
do {
do {
do {
do {
do {
$t0 = $l4 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
C886::f886(($l4 + 16) & 0xFFFFFFFF, $l5, $l2, $l3, 1085468);
$t3 = $l4 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C665::f665(($l4 + 8) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, $l2, $l3, 1085484);
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 36; $t7 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 32; $t10 = $l9; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
$t11 = C114::f114(($l1 + 408) & 0xFFFFFFFF, $l7, $l6);
$l5 = $t11;
$t12 = $l5;
if ($t12) { break 1; }
$t13 = $l0; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 6;
} while (false);
$t15 = $l5 + 24; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 2; }
do {
$t17 = C631::f631(($l5 + 12) & 0xFFFFFFFF, 1085500);
$t18 = $t17;
if ($t18) { break 1; }
C636::f636(($l4 + 40) & 0xFFFFFFFF, $l2, $l3);
break 5;
} while (false);
$t19 = $l4 + 68; $t20 = 10; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 64; $t22 = ($l4 + 32) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C635::f635(($l4 + 40) & 0xFFFFFFFF, 1048686, ($l4 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t23 = C114::f114(($l1 + 408) & 0xFFFFFFFF, $l2, $l3);
$l5 = $t23;
$t24 = ($l5 === 0);
if ($t24) { break 2; }
$t25 = $l5 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l5 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C850::f850(($l4 + 52) & 0xFFFFFFFF, ($l1 + 308) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
C11742::f11742(($l4 + 64) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
C636::f636(((($l4 + 64) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, $l2, $l3);
C11742::f11742(($l4 + 88) & 0xFFFFFFFF, $l5);
$t27 = $l4 + 60; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l4 + 108; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 52; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 100; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
__copy($__astroCompiler_M, $l0, ($l4 + 64) & 0xFFFFFFFF, 48);
break 4;
} while (false);
C636::f636(($l4 + 40) & 0xFFFFFFFF, $l9, $l8);
break 2;
} while (false);
$t33 = $l0; $t34 = 4294967295; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 2;
} while (false);
$t35 = $l5 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l5 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C850::f850(($l4 + 52) & 0xFFFFFFFF, ($l1 + 308) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1]);
C636::f636(($l4 + 76) & 0xFFFFFFFF, $l2, $l3);
C11742::f11742(($l4 + 88) & 0xFFFFFFFF, $l5);
$t37 = $l4 + 48; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l4 + 72; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 40; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 64; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l4 + 52; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l4 + 100; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l4 + 60; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l4 + 108; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l4 + 64) & 0xFFFFFFFF, 48);
} while (false);
$__astroCompiler_G0 = ($l4 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
