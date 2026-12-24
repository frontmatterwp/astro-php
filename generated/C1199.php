<?php
namespace AstroPHP\Internal\Generated;
final class C1199 {
public static function f1199($l0, $l1) {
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
$l3 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967288) & 0xFFFFFFFF;
do {
do {
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 1; }
$t13 = $l2 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
C1200::f1200(unpack('V', $__astroPHP_M, $t13)[1], $l1);
break 2;
} while (false);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
C1201::f1201(unpack('V', $__astroPHP_M, $t14)[1], $l1);
} while (false);
$t15 = ($l4 === 0);
if ($t15) { break 1; }
$l5 = ($l2 + $l3) & 0xFFFFFFFF;
$l4 = $l4 >> (3 & 31);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l2 + ((($l3 === 8)) ? 0 : 8)) & 0xFFFFFFFF;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l2;
$l2 = $l3;
$l3 = $l4;
do {
do {
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l4 !== (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1804::f1804($l1, 44);
break 2;
} while (false);
$t19 = $l1 + 8; $t20 = ($l4 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((unpack('V', $__astroPHP_M, $t21)[1]) + $l4) & 0xFFFFFFFF); $t23 = 44; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
} while (false);
do {
do {
$t24 = $l0; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) !== 1);
if ($t25) { break 1; }
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
C1201::f1201(unpack('V', $__astroPHP_M, $t26)[1], $l1);
break 2;
} while (false);
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
C1200::f1200(unpack('V', $__astroPHP_M, $t27)[1], $l1);
} while (false);
$l0 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l0;
$l3 = ($l2 + ((($l2 === $l5)) ? 0 : 8)) & 0xFFFFFFFF;
$l2 = $l2;
$t28 = $l0;
if ($t28) { continue 1; }
break;
}
} while (false);
do {
$t29 = $l1 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l2 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l2 !== (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
C1804::f1804($l1, 93);
return;
} while (false);
$t32 = $l1 + 8; $t33 = ($l2 + 1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t34)[1]) + $l2) & 0xFFFFFFFF); $t36 = 93; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
