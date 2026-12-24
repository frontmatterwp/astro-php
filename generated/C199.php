<?php
namespace AstroPHP\Internal\Generated;
final class C199 {
public static function f199($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l9 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C204::f204(($l2 + 8) & 0xFFFFFFFF, $l1);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = ord($__astroPHP_M[$t15]);
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = (((((unpack('P', $__astroPHP_M, $t16)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t17) { break 1; }
$t18 = $l1 + 552; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l10 = unpack('P', $__astroPHP_M, $t20)[1];
C484::f484($l1);
$t21 = C711::f711(($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
$l6 = $t21;
do {
$t22 = $l1 + 328; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l1 + 320; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l7 !== (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t25 = $l1 + 324; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (((unpack('V', $__astroPHP_M, $t25)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 328; $t29 = ($l7 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
$l7 = ($l9 & 0xFFFFFFFF);
do {
$t30 = $l1 + 552; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ((ord($__astroPHP_M[$t30])) === 0);
if ($t31) { break 1; }
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) !== 99);
if ($t33) { break 1; }
$t34 = C602::f602($l1);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 1; }
$t36 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l6 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = C712::f712(unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1]);
$l8 = $t38;
do {
$t39 = $l1 + 328; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1 + 320; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l6 !== (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t42 = $l1 + 324; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = (((unpack('V', $__astroPHP_M, $t42)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t44 = $l8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 328; $t46 = ($l6 + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$t47 = $l1 + 553; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l6 = ord($__astroPHP_M[$t47]);
$t48 = $l1 + 553; $t49 = $l6 | 1; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
C710::f710($l2, $l1, $l7, $l5, $l4);
$t50 = $l2 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l2; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$l4 = ord($__astroPHP_M[$t51]);
$t52 = $l1 + 553; $t53 = $l6; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
do {
$t54 = ($l4 !== 3);
if ($t54) { break 1; }
$t55 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l5 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = C713::f713(unpack('V', $__astroPHP_M, $t55)[1], unpack('V', $__astroPHP_M, $t56)[1]);
$l6 = $t57;
do {
$t58 = $l1 + 328; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l7 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l1 + 320; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ($l7 !== (unpack('V', $__astroPHP_M, $t59)[1]));
if ($t60) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t61 = $l1 + 324; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = (((unpack('V', $__astroPHP_M, $t61)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 328; $t65 = ($l7 + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
$t66 = $l0 + 16; $t67 = 4294967295; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 12; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 8; $t71 = $l4; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l0; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 548; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
