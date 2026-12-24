<?php
namespace AstroPHP\Internal\Generated;
final class C986 {
public static function f986($l0, $l1, $l2) {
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 <= (($l4 - $l5) & 0xFFFFFFFF));
if ($t3) { break 1; }
C975::f975($l0, $l5, $l2, 4, 4);
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t7)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l5);
} while (false);
$t8 = $l0 + 8; $t9 = ($l4 + $l2) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = ($l2 === 0);
if ($t12) { break 6; }
$t13 = ($l2 !== 536870911);
if ($t13) { break 2; }
$l4 = 0;
$l6 = 1;
break 3;
} while (false);
$l5 = $l2;
$l6 = 4294967295;
do {
do {
do {
$t14 = $l2;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 1; } else { break 2; }
} while (false);
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$l5 = 1;
$l6 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t16 = $l2;
if ($t16) { break 1; }
$l4 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t17 = C83::f83($l5, 4);
$l4 = $t17;
$t18 = $l4;
if ($t18) { break 1; }
$l4 = $l5;
$l5 = 4;
$l6 = 1;
break 3;
} while (false);
$l4 = $l4;
$l5 = $l2;
} while (false);
$l6 = 0;
} while (false);
$l7 = $l5;
$l5 = $l4;
$t19 = $l6;
if ($t19) { break 4; }
do {
do {
$t20 = $l2;
if ($t20) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t21 = ($l4 === 0);
if ($t21) { break 1; }
__copy($__astroPHP_M, $l5, $l1, $l4);
} while (false);
$l4 = $l2;
} while (false);
$l5 = $l5;
$l6 = $l7;
} while (false);
$t22 = $l0 + 8; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 5;
} while (false);
C87::f87();
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$l5 = $l7;
$l4 = 4;
$l6 = 1;
$t28 = C83::f83($l7, 4);
$l7 = $t28;
$t29 = ($l7 === 0);
if ($t29) { break 1; }
$l5 = $l7;
$l4 = $l8;
$l6 = 0;
} while (false);
$l4 = $l4;
$l5 = $l5;
$t30 = $l6;
if ($t30) { break 2; }
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l5; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 12; $t35 = 1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 8; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t38 = $l3 + 4; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = ($l2 <= (($l4 + 4294967295) & 0xFFFFFFFF));
if ($t40) { break 1; }
C975::f975(($l3 + 4) & 0xFFFFFFFF, 1, $l2, 4, 4);
} while (false);
$t41 = $l3 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = unpack('V', $__astroPHP_M, $t41)[1];
do {
$t42 = ($l5 === 0);
if ($t42) { break 1; }
$t43 = $l3 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t43)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l5);
} while (false);
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
$t44 = $l0 + 8; $t45 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 4; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l3 + 12; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 3;
} while (false);
C1851::f1851($l7, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
