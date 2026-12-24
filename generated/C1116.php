<?php
namespace AstroPHP\Internal\Generated;
final class C1116 {
public static function f1116($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
C1069::f1069($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
C1123::f1123($l0, $l2);
} while (false);
do {
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l2;
$l3 = $l3;
$t13 = (($l3 + 4) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
do {
do {
$t14 = $l3; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) !== 1);
if ($t15) { break 1; }
do {
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l5 === 0);
if ($t17) { break 1; }
do {
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l5 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t21 = $l0 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l2; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + $l5) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 2; }
do {
$t26 = $l0 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF;
$t27 = $l0 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l5 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t29 = $l0 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 4; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + $l5) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C1118::f1118($l0, $l2);
} while (false);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t32 = $l4;
if ($t32) { continue 1; }
break;
}
} while (false);
do {
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l2 === 0);
if ($t34) { break 1; }
do {
$t35 = $l0 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t35)[1])) & 0xFFFFFFFF;
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l2 < (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t38 = $l0 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 4; $t40 = ((unpack('V', $__astroPHP_M, $t38)[1]) + $l2) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
