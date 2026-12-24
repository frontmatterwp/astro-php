<?php
namespace AstroPHP\Internal\Generated;
final class C1030 {
public static function f1030($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = __mul32($l2, 60);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l1;
$l1 = ($l4 + $l2) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l5 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l5) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
$l5 = ($l1 + 8) & 0xFFFFFFFF;
$t11 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l6 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l6 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l5; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l6) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
do {
$l5 = ($l1 + 12) & 0xFFFFFFFF;
$t19 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l6 === 0);
if ($t20) { break 1; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l6 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l5; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l6) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
do {
$l5 = ($l1 + 36) & 0xFFFFFFFF;
$t27 = $l5; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) === 255);
if ($t28) { break 1; }
C1031::f1031($l0, $l5);
} while (false);
do {
$l5 = ($l1 + 44) & 0xFFFFFFFF;
$t29 = $l5; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) === 255);
if ($t30) { break 1; }
C1031::f1031($l0, $l5);
} while (false);
do {
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l5 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l5) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
$l2 = ($l2 + 60) & 0xFFFFFFFF;
$l1 = $l2;
$t39 = ($l3 !== $l2);
if ($t39) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
