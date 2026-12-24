<?php
namespace AstroPHP\Internal\Generated;
final class C1336 {
public static function f1336($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l1, 91);
break 2;
} while (false);
$t3 = $l1 + 8; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF); $t7 = 91; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = C1806::f1806(unpack('V', $__astroPHP_M, $t8)[1], ($l2 + 24) & 0xFFFFFFFF);
C1805::f1805(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 10, $t9);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C1798::f1798($l1, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
do {
do {
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l3 === (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l1 + 8; $t16 = ($l3 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + $l3) & 0xFFFFFFFF); $t19 = 44; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
break 2;
} while (false);
C1804::f1804($l1, 44);
} while (false);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = C1806::f1806(unpack('V', $__astroPHP_M, $t20)[1], ($l2 + 24) & 0xFFFFFFFF);
C1805::f1805(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 10, $t21);
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C1798::f1798($l1, unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1]);
do {
do {
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l0 !== (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1804::f1804($l1, 93);
break 2;
} while (false);
$t27 = $l1 + 8; $t28 = ($l0 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = (((unpack('V', $__astroPHP_M, $t29)[1]) + $l0) & 0xFFFFFFFF); $t31 = 93; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
