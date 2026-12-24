<?php
namespace AstroPHP\Internal\Generated;
final class C987 {
public static function f987($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 4294967295);
if ($t1) { break 1; }
do {
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l1 > $l4);
if ($t3) { break 1; }
$l1 = $l1;
break 2;
} while (false);
do {
$l5 = ($l1 - $l4) & 0xFFFFFFFF;
$t4 = ($l5 <= (($l3 - $l4) & 0xFFFFFFFF));
if ($t4) { break 1; }
C975::f975($l0, $l4, $l5, 4, 4);
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$l7 = ($l6 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t7 = ($l5 >= 2);
if ($t7) { break 1; }
$l5 = $l3;
$l3 = $l7;
break 2;
} while (false);
do {
$l8 = ((($l1 + ($l4 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t8 = ($l8 === 0);
if ($t8) { break 1; }
__fill($__astroPHP_M, $l7, 0, $l8);
} while (false);
$l5 = ((($l5 + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l3 = ((((((((($l3 + $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) - (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
} while (false);
$l7 = $l3;
$l3 = $l5;
do {
$t9 = ($l1 !== $l4);
if ($t9) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$t10 = $l7; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l1 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t14 = $l1;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 3; } else { break 1; }
} while (false);
$t15 = ($l1 > 1073741823);
if ($t15) { break 3; }
$l7 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t16 = ($l7 > 2147483644);
if ($t16) { break 3; }
do {
do {
$t17 = $l7;
if ($t17) { break 1; }
$l3 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
$l3 = $l7;
$l4 = 4;
$l5 = 1;
$t18 = C83::f83($l7, 4);
$l7 = $t18;
$t19 = ($l7 === 0);
if ($t19) { break 5; }
$l3 = $l7;
$l4 = $l1;
} while (false);
$l5 = 0;
break 4;
} while (false);
$t20 = $l0 + 4; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 4;
} while (false);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = unpack('V', $__astroPHP_M, $t22)[1];
if ($t23) { break 3; }
$t24 = $l0 + 4; $t25 = 1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
break 3;
} while (false);
$l4 = 0;
$l5 = 1;
} while (false);
$l4 = $l4;
$l3 = $l3;
$t26 = $l5;
if ($t26) { break 2; }
$t27 = $l2 + 12; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 8; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 4; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
do {
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ((unpack('V', $__astroPHP_M, $t33)[1]) === 0);
if ($t34) { break 1; }
$t35 = $l0 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
do {
$t36 = $l4;
if ($t36) { break 1; }
C976::f976(($l2 + 4) & 0xFFFFFFFF);
} while (false);
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (unpack('V', $__astroPHP_M, $t37)[1]); $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 12; $t41 = 1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
do {
do {
$t42 = $l2 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l1 > $l4);
if ($t43) { break 1; }
$l1 = $l1;
break 2;
} while (false);
do {
$l3 = ($l1 - $l4) & 0xFFFFFFFF;
$t44 = $l2 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l3 <= (((unpack('V', $__astroPHP_M, $t44)[1]) - $l4) & 0xFFFFFFFF));
if ($t45) { break 1; }
C975::f975(($l2 + 4) & 0xFFFFFFFF, $l4, $l3, 4, 4);
} while (false);
$t46 = $l2 + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l6 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$l7 = ($l6 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t48 = ($l3 >= 2);
if ($t48) { break 1; }
$l3 = $l5;
$l5 = $l7;
break 2;
} while (false);
do {
$l8 = ((($l1 + ($l4 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t49 = ($l8 === 0);
if ($t49) { break 1; }
__fill($__astroPHP_M, $l7, 0, $l8);
} while (false);
$l3 = ((($l3 + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l5 = ((((((((($l5 + $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) - (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
$l3 = $l3;
do {
$t50 = ($l1 !== $l4);
if ($t50) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$t51 = $l5; $t52 = 0; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l1 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t53 = $l2 + 4; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l0; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l1 = $l1;
$t56 = $l0 + 8; $t57 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 12; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
