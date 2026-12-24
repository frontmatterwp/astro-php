<?php
namespace AstroPHP\Internal\Generated;
final class C1203 {
public static function f1203($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l1, 91);
break 2;
} while (false);
$t3 = $l1 + 8; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF); $t7 = 91; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
do {
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
C1204::f1204($l3, $l1);
$l2 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l0 = ($l2 + 4294967280) & 0xFFFFFFFF;
$t11 = ($l0 === 0);
if ($t11) { break 1; }
$l4 = ($l3 + $l2) & 0xFFFFFFFF;
$l0 = $l0 >> (4 & 31);
$l5 = ($l3 + 16) & 0xFFFFFFFF;
$l3 = ($l5 + ((($l2 === 16)) ? 0 : 16)) & 0xFFFFFFFF;
$l2 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$l2 = $l3;
$l3 = $l0;
do {
do {
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l0 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l0 !== (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C1804::f1804($l1, 44);
break 2;
} while (false);
$t15 = $l1 + 8; $t16 = ($l0 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + $l0) & 0xFFFFFFFF); $t19 = 44; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
} while (false);
C1204::f1204($l5, $l1);
$l5 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = $l5;
$l3 = ($l2 + ((($l2 === $l4)) ? 0 : 16)) & 0xFFFFFFFF;
$l2 = $l2;
$t20 = $l5;
if ($t20) { continue 1; }
break;
}
} while (false);
do {
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l2 !== (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1804::f1804($l1, 93);
return;
} while (false);
$t24 = $l1 + 8; $t25 = ($l2 + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t26)[1]) + $l2) & 0xFFFFFFFF); $t28 = 93; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
