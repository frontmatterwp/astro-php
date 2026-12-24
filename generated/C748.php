<?php
namespace AstroPHP\Internal\Generated;
final class C748 {
public static function f748($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
C496::f496(($l3 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 18);
if ($t2) { break 1; }
C558::f558(($l3 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 9);
if ($t4) { break 1; }
C138::f138($l1);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C1618::f1618(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t5)[1]);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l2 = ord($__astroPHP_M[$t7]);
break 3;
} while (false);
$t8 = C544::f544($l1, $l4, 0, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$l4 = $t8;
do {
$t9 = (($l2 & 255) === 0);
if ($t9) { break 1; }
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 84; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (unpack('V', $__astroPHP_M, $t11)[1]); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = C630::f630(unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t12)[1]);
$l5 = $t13;
do {
$t14 = $l1 + 328; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 320; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l2 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t17 = $l1 + 324; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t19 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 328; $t21 = ($l2 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$l1 = $l4;
$l2 = 34;
break 2;
} while (false);
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
C675::f675(($l3 + 8) & 0xFFFFFFFF, $l1, ((unpack('P', $__astroPHP_M, $t22)[1]) & 0xFFFFFFFF), ($l3 + 28) & 0xFFFFFFFF);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l2 = ord($__astroPHP_M[$t24]);
} while (false);
$t25 = $l0 + 4; $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
