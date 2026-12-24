<?php
namespace AstroPHP\Internal\Generated;
final class C944 {
public static function f944($l0, $l1, $l2, $l3) {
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
$l11 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
$t0 = (($l1 & 255) !== 12);
if ($t0) { break 1; }
do {
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 0);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = C927::f927(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
$l5 = $t5;
do {
$t6 = $l3 + 328; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 320; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l1 !== (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C201::f201(($l3 + 320) & 0xFFFFFFFF);
} while (false);
$t9 = $l3 + 324; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (((unpack('V', $__astroPHP_M, $t9)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 328; $t13 = ($l1 + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l6 = ord($__astroPHP_M[$t15]);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l7 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l8 = ord($__astroPHP_M[$t17]);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l9 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l10 = unpack('V', $__astroPHP_M, $t19)[1];
do {
do {
$t20 = $l3 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l11 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l11 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l3 >= 28);
if ($t23) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l3 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l1 + 16; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l2 = $l3;
} while (false);
$l1 = $l2;
$l2 = $l1;
do {
$t28 = $l1;
if ($t28) { break 1; }
$t29 = C1786::f1786($l11, 4, 28);
$l2 = $t29;
} while (false);
$l2 = $l2;
$t30 = ($l2 === 0);
if ($t30) { break 2; }
$t31 = $l2 + 24; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 20; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 16; $t36 = $l6; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$t37 = $l2 + 12; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 8; $t40 = $l8; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l2 + 4; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2; $t44 = $l10; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l1 = 16;
$l2 = $l2;
break 3;
} while (false);
C585::f585(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t45 = $l4 + 8; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l1 = ord($__astroPHP_M[$t45]);
$t46 = $l4 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l2 = unpack('V', $__astroPHP_M, $t46)[1];
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = $l0; $t48 = $l1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l0 + 4; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
