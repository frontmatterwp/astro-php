<?php
namespace AstroPHP\Internal\Generated;
final class C726 {
public static function f726($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l13 = 0;
$l14 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l13 = unpack('P', $__astroPHP_M, $t0)[1];
$l2 = ($l13 & 0xFFFFFFFF);
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l0 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l0, $l2, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l1 + 32) & 0xFFFFFFFF, $l0);
$t8 = $l1 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l13 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l14 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l14; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l3 = 255;
do {
$t14 = (((($l14 & 0xFFFFFFFF)) & 255) !== 110);
if ($t14) { break 1; }
$t15 = $l0 + 548; $t16 = __shru64($l13, 32); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151(($l1 + 32) & 0xFFFFFFFF, $l0);
$t17 = $l1 + 32; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l13 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 40; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 296; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 288; $t22 = $l13; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
C204::f204(($l1 + 24) & 0xFFFFFFFF, $l0);
$t23 = $l1 + 28; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 24; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l4 = ord($__astroPHP_M[$t24]);
$t25 = C602::f602($l0);
$l5 = $t25;
do {
$t26 = $l0 + 296; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 133);
if ($t27) { break 1; }
C149::f149($l0, 133);
} while (false);
$t28 = $l0 + 292; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 548; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C151::f151(($l1 + 32) & 0xFFFFFFFF, $l0);
$t31 = $l1 + 32; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l13 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 40; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 296; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l0 + 288; $t36 = $l13; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l5 = $l5;
$l6 = $l3;
$l3 = $l4;
} while (false);
$l3 = $l3;
$l4 = $l6;
$l6 = $l5;
$t37 = $l0 + 288; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l7 = unpack('V', $__astroPHP_M, $t37)[1];
C148::f148(($l1 + 32) & 0xFFFFFFFF, $l0, 109, 132);
$t38 = $l0 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l8 = unpack('V', $__astroPHP_M, $t38)[1];
do {
do {
$t39 = $l0 + 544; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l9 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l9 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l10 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l10 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l11 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l11 >= 32);
if ($t42) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l11 = (($l11 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t43 = $l10; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l11 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = $l10 + 16; $t46 = $l11; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l5 = $l11;
} while (false);
$l10 = $l5;
$l5 = $l10;
do {
$t47 = $l10;
if ($t47) { break 1; }
$t48 = C1786::f1786($l9, 4, 32);
$l5 = $t48;
} while (false);
do {
$l5 = $l5;
$t49 = ($l5 === 0);
if ($t49) { break 1; }
$t50 = $l5 + 4; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5; $t53 = $l7; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l5 + 24; $t55 = 4294967295; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 32; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l5 + 8; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l1 + 40; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l5 + 16; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
do {
do {
$t62 = (($l3 & 255) !== 255);
if ($t62) { break 1; }
$l3 = 255;
break 2;
} while (false);
$t63 = $l1 + 36; $t64 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 32; $t66 = $l3; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
C1504::f1504(($l1 + 16) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t67 = $l1 + 16; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l7 = unpack('V', $__astroPHP_M, $t67)[1];
C1504::f1504(($l1 + 8) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
do {
do {
$t68 = $l6;
if ($t68) { break 1; }
$t69 = $l1 + 12; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l10 = unpack('V', $__astroPHP_M, $t69)[1];
break 2;
} while (false);
$t70 = $l6 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l10 = unpack('V', $__astroPHP_M, $t70)[1];
} while (false);
$l10 = $l10;
$l7 = $l7;
$l3 = $l3;
$l4 = $l4;
} while (false);
$l4 = $l4;
$l8 = $l3;
$l7 = $l7;
$l10 = $l10;
$t71 = $l0 + 548; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l11 = unpack('V', $__astroPHP_M, $t71)[1];
do {
do {
$t72 = $l0 + 544; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l12 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l12 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l3 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l3 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l9 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l9 >= 44);
if ($t75) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l9 = (($l9 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t76 = $l3; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l9 < (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
$t78 = $l3 + 16; $t79 = $l9; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l0 = $l9;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t80 = $l3;
if ($t80) { break 1; }
$t81 = C1786::f1786($l12, 4, 44);
$l0 = $t81;
} while (false);
$l0 = $l0;
$t82 = ($l0 === 0);
if ($t82) { break 1; }
$t83 = $l0 + 36; $t84 = 4294967295; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l0 + 32; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 28; $t88 = 4294967295; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 24; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 20; $t92 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 16; $t94 = $l8; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l0 + 12; $t96 = $l10; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 8; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 4; $t100 = $l11; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0; $t102 = $l2; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
