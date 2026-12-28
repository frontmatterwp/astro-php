<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3498 {
public static function f3498($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 14; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l7 = (ord($__astroCompiler_M[$t6])) & 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = 0;
$t7 = $l7;
if ($t7) { break 2; }
$l9 = $l3 ^ 1;
$t8 = $l1 + 12; $t9 = $l9; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
C974::f974(($l2 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 5; }
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l11 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 24; $t14 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 28; $t16 = ($l10 + $l11) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C315::f315($l2, ($l2 + 24) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (((unpack('V', $__astroCompiler_M, $t17)[1]) & 1) === 0);
if ($t18) { break 1; }
$t19 = $l3 & 1;
if ($t19) { break 2; }
do {
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l3 >= 128);
if ($t21) { break 1; }
$l3 = 1;
break 5;
} while (false);
$t22 = ($l3 >= 2048);
if ($t22) { break 3; }
$l3 = 2;
break 4;
} while (false);
$t23 = (($l3 & 1) === 0);
if ($t23) { break 4; }
} while (false);
$t24 = $l0 + 8; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l8 = 1;
break 5;
} while (false);
$l3 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
$t28 = $l1 + 4; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l3 = $l9;
continue 2;
} while (false);
break;
}
$t30 = $l1 + 14; $t31 = 1; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
} while (false);
$t32 = $l0; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 4;
} while (false);
do {
$t34 = $l1 + 52; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l4 > $l3);
if ($t36) { break 1; }
$t37 = $l0; $t38 = 0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 4;
} while (false);
$t39 = $l1 + 12; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 48; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C91::f91(($l2 + 16) & 0xFFFFFFFF, ord($__astroCompiler_M[$t39]), ((unpack('V', $__astroCompiler_M, $t40)[1]) + $l3) & 0xFFFFFFFF, ($l4 - $l3) & 0xFFFFFFFF);
$l10 = 0;
do {
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) !== 1);
if ($t42) { break 1; }
$t43 = $l2 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + $l3) & 0xFFFFFFFF;
$t44 = $l0 + 4; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t46 = $l0 + 8; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l10 = 1;
} while (false);
$t48 = $l0; $t49 = $l10; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 4; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t52 = $l1 + 60; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l3 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l1 + 56; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l10 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l1 + 52; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l11 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l1 + 48; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('V', $__astroCompiler_M, $t55)[1];
do {
$t56 = $l1 + 36; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ((unpack('V', $__astroCompiler_M, $t56)[1]) === 4294967295);
if ($t57) { break 1; }
C3755::f3755($l0, $l4, $l9, $l11, $l10, $l3, 0);
break 3;
} while (false);
C3755::f3755($l0, $l4, $l9, $l11, $l10, $l3, 1);
break 2;
} while (false);
C11805::f11805($l5, $l6, $l4, $l6, 1136988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
