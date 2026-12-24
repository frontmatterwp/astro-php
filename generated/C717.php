<?php
namespace AstroPHP\Internal\Generated;
final class C717 {
public static function f717($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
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
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l9 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l10 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l10; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
do {
do {
do {
do {
$t14 = (((($l10 & 0xFFFFFFFF)) & 255) + 4294967188) & 0xFFFFFFFF;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 3; } else { break 1; }
} while (false);
C537::f537(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
do {
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l5 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l6 >= 28);
if ($t18) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t19 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l6 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l5 + 16; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l7 = $l6;
} while (false);
$l5 = $l7;
$l7 = $l5;
do {
$t23 = $l5;
if ($t23) { break 1; }
$t24 = C1786::f1786($l4, 4, 28);
$l7 = $t24;
} while (false);
$l7 = $l7;
$t25 = ($l7 === 0);
if ($t25) { break 4; }
$t26 = $l2 + 56; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l7 + 24; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 48; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l7 + 16; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l7 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l2 + 32; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l7; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l7 = $l7;
$l5 = 0;
break 3;
} while (false);
C714::f714(($l2 + 16) & 0xFFFFFFFF, $l1);
$t38 = $l2 + 20; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l7 = unpack('V', $__astroPHP_M, $t38)[1];
$l5 = 2;
break 2;
} while (false);
C715::f715(($l2 + 24) & 0xFFFFFFFF, $l1);
$t39 = $l2 + 28; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 24; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l5 = ord($__astroPHP_M[$t40]);
} while (false);
$l5 = $l5;
$l7 = $l7;
$l6 = ($l9 & 0xFFFFFFFF);
$t41 = $l1 + 296; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = (((((unpack('P', $__astroPHP_M, $t41)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t42) { break 2; }
$t43 = $l1 + 552; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = (((ord($__astroPHP_M[$t43])) & 1) === 0);
if ($t44) { break 2; }
$t45 = $l1 + 288; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l9 = unpack('P', $__astroPHP_M, $t45)[1];
C484::f484($l1);
$t46 = C711::f711(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
$l8 = $t46;
do {
$t47 = $l1 + 328; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 320; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l4 !== (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t50 = $l1 + 324; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = (((unpack('V', $__astroPHP_M, $t50)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t52 = $l8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 328; $t54 = ($l4 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = $l1 + 553; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$l4 = ord($__astroPHP_M[$t55]);
$t56 = $l1 + 553; $t57 = $l4 | 1; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
C710::f710(($l2 + 8) & 0xFFFFFFFF, $l1, $l6, $l5, $l7);
$t58 = $l2 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l5 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2 + 8; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l7 = ord($__astroPHP_M[$t59]);
$t60 = $l1 + 553; $t61 = $l4; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
do {
$t62 = ($l7 !== 3);
if ($t62) { break 1; }
$t63 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l5 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = C713::f713(unpack('V', $__astroPHP_M, $t63)[1], unpack('V', $__astroPHP_M, $t64)[1]);
$l4 = $t65;
do {
$t66 = $l1 + 328; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l6 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 320; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l6 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t69 = $l1 + 324; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t69)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 328; $t73 = ($l6 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
$t74 = $l0 + 16; $t75 = 4294967295; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0 + 12; $t77 = $l5; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 8; $t79 = $l7; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l0; $t81 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1 + 548; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l0 + 4; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
