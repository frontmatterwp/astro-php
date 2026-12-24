<?php
namespace AstroPHP\Internal\Generated;
final class C597 {
public static function f597($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l0 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (ord($__astroPHP_M[$t2])) & 64;
if ($t3) { break 1; }
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 0);
if ($t5) { break 1; }
C1504::f1504(($l2 + 24) & 0xFFFFFFFF, $l3);
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = C598::f598(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
$l3 = $t8;
do {
$t9 = $l0 + 328; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 320; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l1 !== (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t12 = $l0 + 324; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = (((unpack('V', $__astroPHP_M, $t12)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 328; $t16 = ($l1 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
do {
$t17 = $l1 + 32; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l1 = ord($__astroPHP_M[$t17]);
$t18 = ($l1 === 2);
if ($t18) { break 1; }
$t19 = C1585::f1585($l1);
$t20 = ($t19 === 0);
if ($t20) { break 2; }
C1504::f1504(($l2 + 16) & 0xFFFFFFFF, $l3);
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = C599::f599(unpack('V', $__astroPHP_M, $t21)[1], unpack('V', $__astroPHP_M, $t22)[1]);
$l3 = $t23;
do {
$t24 = $l0 + 328; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l0 + 320; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l1 !== (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t27 = $l0 + 324; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (((unpack('V', $__astroPHP_M, $t27)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 328; $t31 = ($l1 + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C1504::f1504(($l2 + 8) & 0xFFFFFFFF, $l3);
$t32 = $l2 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = C600::f600(unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1]);
$l3 = $t34;
do {
$t35 = $l0 + 328; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l0 + 320; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l1 !== (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t38 = $l0 + 324; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (((unpack('V', $__astroPHP_M, $t38)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 328; $t42 = ($l1 + 1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
