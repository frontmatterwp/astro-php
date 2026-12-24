<?php
namespace AstroPHP\Internal\Generated;
final class C1088 {
public static function f1088($l0, $l1) {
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
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C1037::f1037($l0, $l2);
} while (false);
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$l2 = __mul32($l2, 48);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1048::f1048($l0, $l4);
$l5 = ($l2 + 4294967248) & 0xFFFFFFFF;
$l2 = $l5;
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$t6 = $l5;
if ($t6) { continue 1; }
break;
}
} while (false);
do {
$t7 = $l3 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l6 === 0);
if ($t8) { break 1; }
do {
$t9 = $l6 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l3 = __mul32($l2, 20);
$t11 = $l6 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l4 = $l2;
$l2 = ($l7 + $l4) & 0xFFFFFFFF;
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l5 === 0);
if ($t13) { break 1; }
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l5 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l5) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l5 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l5 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l2; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l5) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l2 = $l4;
$t28 = ($l3 !== $l4);
if ($t28) { continue 1; }
break;
}
} while (false);
C1049::f1049($l0, ($l6 + 24) & 0xFFFFFFFF);
$t29 = $l6 + 44; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l2 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l2 === 0);
if ($t30) { break 1; }
do {
$t31 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l4 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l4 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l4 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l4) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l4 === 0);
if ($t40) { break 1; }
do {
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF;
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l4 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t44 = $l0 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l2 + 4; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l4) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
do {
$t47 = $l1 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l2 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l2 === 0);
if ($t48) { break 1; }
do {
$t49 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l4 === 0);
if ($t50) { break 1; }
do {
$t51 = $l0 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF;
$t52 = $l0 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l4 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l2; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + $l4) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t57 = $l2 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l4 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l4 === 0);
if ($t58) { break 1; }
do {
$t59 = $l0 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t59)[1])) & 0xFFFFFFFF;
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l4 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t62 = $l0 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l2 + 4; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) + $l4) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
