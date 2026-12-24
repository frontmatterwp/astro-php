<?php
namespace AstroPHP\Internal\Generated;
final class C1086 {
public static function f1086($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = __mul32($l2, 24);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l2;
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$t3 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l2 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l6; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
$t11 = (($l6 + 16) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l7 === 0);
if ($t13) { break 1; }
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l7 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l7) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l7 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l7 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l2 + 4; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l7) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
$l2 = ($l6 + 4) & 0xFFFFFFFF;
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l6 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l2; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l6) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l2 = $l6;
$t36 = ($l3 !== $l6);
if ($t36) { continue 1; }
break;
}
} while (false);
do {
$t37 = $l1 + 24; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l6 === 0);
if ($t39) { break 1; }
do {
$t40 = $l0 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t40)[1])) & 0xFFFFFFFF;
$t41 = $l0 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ($l6 < (unpack('V', $__astroPHP_M, $t41)[1]));
if ($t42) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t43 = $l0 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l2; $t45 = ((unpack('V', $__astroPHP_M, $t43)[1]) + $l6) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t46 = $l2 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l6 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l6 === 0);
if ($t47) { break 1; }
do {
$t48 = $l0 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t48)[1])) & 0xFFFFFFFF;
$t49 = $l0 + 12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ($l6 < (unpack('V', $__astroPHP_M, $t49)[1]));
if ($t50) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t51 = $l0 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l2 + 4; $t53 = ((unpack('V', $__astroPHP_M, $t51)[1]) + $l6) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
