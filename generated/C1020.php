<?php
namespace AstroPHP\Internal\Generated;
final class C1020 {
public static function f1020($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$l5 = $l5;
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l6 === 4294967295);
if ($t5) { break 1; }
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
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
$t8 = ($l5 >= $l7);
if ($t8) { break 1; }
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
$t10 = ($l6 === 4294967295);
if ($t10) { break 1; }
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$l2 = $l5;
$l4 = 4294967295;
do {
do {
$t12 = $l5;
if ($t12 === 0) { break 13; } elseif ($t12 === 1) { break 1; } else { break 2; }
} while (false);
$t13 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$l2 = 1;
break 3;
} while (false);
do {
do {
do {
$t14 = $l5;
if ($t14) { break 1; }
$l2 = 4;
$l7 = 0;
break 2;
} while (false);
C87::f87();
do {
$l7 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t15 = C83::f83($l7, 4);
$l2 = $t15;
$t16 = $l2;
if ($t16) { break 1; }
$l2 = $l7;
$l7 = 4;
$l4 = 1;
break 3;
} while (false);
$l2 = $l2;
$l7 = $l5;
} while (false);
$l4 = 0;
} while (false);
$l8 = $l7;
$l2 = $l2;
$t17 = $l4;
if ($t17) { break 4; }
do {
$t18 = $l5;
if ($t18) { break 1; }
$l7 = 0;
break 11;
} while (false);
$l7 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t19 = ($l7 === 0);
if ($t19) { break 9; }
__copy($__astroPHP_M, $l2, $l6, $l7);
break 9;
} while (false);
$l7 = $l5;
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
} while (false);
$l4 = 4294967295;
break 9;
} while (false);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
do {
do {
$t22 = ($l4 === 4294967295);
if ($t22) { break 1; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$l1 = $l5;
$l4 = 4294967295;
do {
do {
$t24 = $l5;
if ($t24 === 0) { break 9; } elseif ($t24 === 1) { break 1; } else { break 2; }
} while (false);
$t25 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l7 = unpack('V', $__astroPHP_M, $t25)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t26 = $l5;
if ($t26) { break 1; }
$l1 = 4;
$l7 = 0;
break 2;
} while (false);
C87::f87();
do {
$l7 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t27 = C83::f83($l7, 4);
$l1 = $t27;
$t28 = $l1;
if ($t28) { break 1; }
$l1 = $l7;
$l7 = 4;
$l4 = 1;
break 3;
} while (false);
$l1 = $l1;
$l7 = $l5;
} while (false);
$l4 = 0;
} while (false);
$l8 = $l7;
$l1 = $l1;
$t29 = $l4;
if ($t29) { break 4; }
do {
$t30 = $l5;
if ($t30) { break 1; }
$l7 = 0;
break 7;
} while (false);
$l7 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t31 = ($l7 === 0);
if ($t31) { break 5; }
__copy($__astroPHP_M, $l1, $l6, $l7);
break 5;
} while (false);
$l7 = $l5;
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
} while (false);
$l4 = 4294967295;
break 5;
} while (false);
C1851::f1851($l8, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l8, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l5;
} while (false);
$l1 = $l1;
$l4 = $l8;
} while (false);
$t33 = $l3 + 12; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 8; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 4; $t38 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C983::f983(($l3 + 4) & 0xFFFFFFFF, $l2);
$t39 = $l3 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l0 + 8; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 4; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
break 4;
} while (false);
$l7 = $l5;
} while (false);
$l2 = $l2;
$l4 = $l8;
} while (false);
$t45 = $l3 + 12; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 8; $t48 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 4; $t50 = $l4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C983::f983(($l3 + 4) & 0xFFFFFFFF, $l1);
$t51 = $l3 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 4; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
