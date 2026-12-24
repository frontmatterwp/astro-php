<?php
namespace AstroPHP\Internal\Generated;
final class C1118 {
public static function f1118($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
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
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) !== 1);
if ($t10) { break 1; }
C1070::f1070($l0, $l2);
break 2;
} while (false);
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l3 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l3 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 === 0);
if ($t20) { break 1; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l3 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 4; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l3) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
do {
$t27 = $l1 + 16; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l2 = ord($__astroPHP_M[$t27]);
$t28 = ($l2 === 255);
if ($t28) { break 1; }
$t29 = $l1 + 20; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
do {
do {
do {
do {
$t30 = $l2;
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 3; } elseif ($t30 === 3) { break 4; } else { break 1; }
} while (false);
do {
$t31 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l2 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l2 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l2 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l3; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l2) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
$t39 = $l3 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l2 === 0);
if ($t40) { break 4; }
do {
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF;
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l2 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t44 = $l0 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 4; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l2) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 4;
} while (false);
C1119::f1119($l0, $l3);
break 3;
} while (false);
C1052::f1052($l0, $l3);
break 2;
} while (false);
C1053::f1053($l0, $l3);
} while (false);
do {
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l2 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l2 === 0);
if ($t48) { break 1; }
do {
$t49 = $l0 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t49)[1])) & 0xFFFFFFFF;
$t50 = $l0 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l2 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t52 = $l0 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 4; $t54 = ((unpack('V', $__astroPHP_M, $t52)[1]) + $l2) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
