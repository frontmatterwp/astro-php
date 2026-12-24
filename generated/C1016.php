<?php
namespace AstroPHP\Internal\Generated;
final class C1016 {
public static function f1016($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 8; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l4; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
do {
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l5 === 4294967295);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
break 2;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
do {
do {
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l2 === 4294967295);
if ($t11) { break 1; }
$t12 = $l4 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
break 2;
} while (false);
$t13 = $l4 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
} while (false);
$l6 = ($l6 - $l7) & 0xFFFFFFFF;
do {
do {
do {
$t14 = ($l2 === 4294967295);
if ($t14) { break 1; }
$t15 = $l4 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l6 <= (($l2 - $l7) & 0xFFFFFFFF));
if ($t16) { break 2; }
C975::f975($l4, $l7, $l6, 4, 4);
break 2;
} while (false);
$t17 = $l4 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$l2 = ($l7 + $l6) & 0xFFFFFFFF;
$t18 = ($l2 < 2);
if ($t18) { break 1; }
do {
do {
$t19 = ($l2 > 1073741823);
if ($t19) { break 1; }
$l8 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t20 = ($l8 > 2147483644);
if ($t20) { break 1; }
C87::f87();
$l6 = $l8;
$l9 = 4;
$l10 = 1;
$t21 = C83::f83($l8, 4);
$l8 = $t21;
$t22 = ($l8 === 0);
if ($t22) { break 2; }
$l6 = $l8;
$l9 = $l2;
$l10 = 0;
break 2;
} while (false);
$l9 = 0;
$l10 = 1;
} while (false);
$l9 = $l9;
$l2 = $l6;
$t23 = $l10;
if ($t23) { break 2; }
$l6 = 0;
do {
$t24 = ($l7 === 0);
if ($t24) { break 1; }
$t25 = $l4 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l2; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l6 = 1;
} while (false);
$t28 = $l4 + 8; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 4; $t31 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4; $t33 = $l9; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
C987::f987($l4, $l3);
do {
do {
$t34 = ($l5 === 4294967295);
if ($t34) { break 1; }
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l2 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
break 2;
} while (false);
do {
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ((unpack('V', $__astroPHP_M, $t37)[1]) === 1);
if ($t38) { break 1; }
$l2 = 0;
$l1 = 4;
break 2;
} while (false);
$l2 = 1;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
C986::f986($l4, $l1, $l2);
C984::f984($l4);
$t39 = $l4 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l0 + 8; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l9, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
