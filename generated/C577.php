<?php
namespace AstroPHP\Internal\Generated;
final class C577 {
public static function f577($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 107);
if ($t2) { break 1; }
C149::f149($l1, 107);
} while (false);
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l12 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l12; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l5 = ord($__astroPHP_M[$t13]);
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 130);
if ($t15) { break 1; }
C149::f149($l1, 130);
} while (false);
$t16 = $l1 + 292; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 548; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l12 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 296; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 288; $t24 = $l12; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
C526::f526($l2, $l1, ($l12 & 0xFFFFFFFF));
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l7 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l8 = ord($__astroPHP_M[$t27]);
do {
$t28 = $l1 + 543; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (((((ord($__astroPHP_M[$t28])) + 4294967291) & 0xFFFFFFFF) & 255) > 1);
if ($t29) { break 1; }
$t30 = C811::f811($l3, $l6);
$l9 = $t30;
do {
$t31 = $l1 + 328; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l10 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 320; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l10 !== (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t34 = $l1 + 324; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t34)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t36 = $l9; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 328; $t38 = ($l10 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
do {
do {
$t39 = $l1 + 544; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l11 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l11 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l10 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l10 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l9 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l9 >= 28);
if ($t42) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t43 = $l10; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l9 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = $l10 + 16; $t46 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l1 = $l9;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t47 = $l10;
if ($t47) { break 1; }
$t48 = C1786::f1786($l11, 4, 28);
$l1 = $t48;
} while (false);
do {
$l1 = $l1;
$t49 = $l1;
if ($t49) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l1 + 24; $t51 = 4294967295; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 16; $t53 = $l8; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 8; $t55 = $l5; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 4; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 20; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 12; $t63 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 4; $t65 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0; $t67 = 36; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
