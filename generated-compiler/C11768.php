<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11768 {
public static function f11768($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = $l3 & 1;
if ($t0) { break 1; }
$t1 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = $l5;
if ($t2) { break 2; }
$l5 = 0;
break 3;
} while (false);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (__indirect(unpack('V', $__astroCompiler_M, $t3)[1], 'I32,I32,I32->I32'))($l0, $l2, $l3 >> (1 & 31));
$l5 = $t4;
break 2;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l2 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t6 = (__s32((__s8_32($l5 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$l9 = $l5 & 255;
$t7 = ($l9 === 128);
if ($t7) { break 2; }
$t8 = ($l9 !== 192);
if ($t8) { break 4; }
$t9 = $l4 + 4; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 8; $t14 = 1610612768; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l5 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (__indirect(unpack('V', $__astroCompiler_M, $t16)[1], 'I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t15)[1], $l4);
$t18 = ($t17 === 0);
if ($t18) { break 3; }
$l5 = 1;
break 7;
} while (false);
do {
$l5 = $l5 & 255;
$t19 = (__indirect($l6, 'I32,I32,I32->I32'))($l0, $l8, $l5);
$t20 = $t19;
if ($t20) { break 1; }
$l2 = ($l8 + $l5) & 0xFFFFFFFF;
break 5;
} while (false);
$l5 = 1;
break 6;
} while (false);
do {
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t21 = $l2 + 1; if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$l2 = (ord($__astroCompiler_M[$t21]) | (ord($__astroCompiler_M[$t21 + 1]) << 8));
$t22 = (__indirect($l6, 'I32,I32,I32->I32'))($l0, $l5, $l2);
$t23 = $t22;
if ($t23) { break 1; }
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = 1;
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = $l8;
break 2;
} while (false);
$l10 = 1610612768;
do {
$t24 = (($l5 & 1) === 0);
if ($t24) { break 1; }
$l8 = ($l2 + 5) & 0xFFFFFFFF;
$t25 = $l2 + 1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
} while (false);
$l9 = 0;
do {
do {
$t26 = $l5 & 2;
if ($t26) { break 1; }
$l11 = 0;
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t27 = $l8; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$l11 = (ord($__astroCompiler_M[$t27]) | (ord($__astroCompiler_M[$t27 + 1]) << 8));
} while (false);
do {
do {
$t28 = $l5 & 4;
if ($t28) { break 1; }
$l8 = $l2;
break 2;
} while (false);
$l8 = ($l2 + 2) & 0xFFFFFFFF;
$t29 = $l2; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$l9 = (ord($__astroCompiler_M[$t29]) | (ord($__astroCompiler_M[$t29 + 1]) << 8));
} while (false);
do {
do {
$t30 = $l5 & 8;
if ($t30) { break 1; }
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t31 = $l8; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$l7 = (ord($__astroCompiler_M[$t31]) | (ord($__astroCompiler_M[$t31 + 1]) << 8));
} while (false);
do {
$t32 = (($l5 & 16) === 0);
if ($t32) { break 1; }
$t33 = (($l3 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t33 < 0 || $t33 + 2 > $__astroCompiler_N) __oob($t33);
$l11 = (ord($__astroCompiler_M[$t33]) | (ord($__astroCompiler_M[$t33 + 1]) << 8));
} while (false);
do {
$t34 = (($l5 & 32) === 0);
if ($t34) { break 1; }
$t35 = (($l3 + ((($l9 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$l9 = (ord($__astroCompiler_M[$t35]) | (ord($__astroCompiler_M[$t35 + 1]) << 8));
} while (false);
$t36 = $l4 + 14; $t37 = $l9; if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255);
$t38 = $l4 + 12; $t39 = $l11; if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255);
$t40 = $l4 + 8; $t41 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 4; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4; $t45 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
do {
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t46 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l5 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (__indirect(unpack('V', $__astroCompiler_M, $t47)[1], 'I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t46)[1], $l4);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t50 = $l2; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$l5 = ord($__astroCompiler_M[$t50]);
$t51 = $l5;
if ($t51) { continue 1; }
break;
}
$l5 = 0;
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
