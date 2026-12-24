<?php
namespace AstroPHP\Internal\Generated;
final class C1052 {
public static function f1052($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C1116::f1116($l0, unpack('V', $__astroPHP_M, $t8)[1]);
do {
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1051::f1051($l0, $l3);
$l4 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t12 = $l4;
if ($t12) { continue 1; }
break;
}
} while (false);
do {
$t13 = $l1 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
do {
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l3 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + $l3) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
C1069::f1069($l0, ($l2 + 8) & 0xFFFFFFFF);
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l3 === 0);
if ($t24) { break 1; }
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t25)[1])) & 0xFFFFFFFF;
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l3 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l2 + 4; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l3) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
do {
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l2 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l2 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l2 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 4; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l2) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
