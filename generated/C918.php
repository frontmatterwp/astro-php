<?php
namespace AstroPHP\Internal\Generated;
final class C918 {
public static function f918($l0) {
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
$t10 = $l0 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C451::f451(($l1 + 24) & 0xFFFFFFFF, $l0);
$t14 = $l0 + 548; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$l4 = ($l13 & 0xFFFFFFFF);
$l5 = (($l3 > $l4)) ? $l3 : $l4;
$t15 = $l1 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = ord($__astroPHP_M[$t16]);
do {
$t17 = $l0 + 296; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) === 132);
if ($t18) { break 1; }
C149::f149($l0, 132);
} while (false);
$t19 = $l0 + 292; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 548; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l1 + 32) & 0xFFFFFFFF, $l0);
$t22 = $l1 + 32; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l13 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l1 + 40; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 296; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0 + 288; $t27 = $l13; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0 + 304; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 308; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
C1741::f1741(($l1 + 16) & 0xFFFFFFFF, $l4, $l5, unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1]);
$t30 = $l1 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
C1767::f1767(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1]);
$t32 = $l1 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l9 = unpack('V', $__astroPHP_M, $t33)[1];
do {
do {
$t34 = $l0 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l10 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l10 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l11 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l11 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l12 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l12 >= 20);
if ($t37) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l12 = (($l12 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t38 = $l11; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l12 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l11 + 16; $t41 = $l12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l3 = $l12;
} while (false);
$l11 = $l3;
$l3 = $l11;
do {
$t42 = $l11;
if ($t42) { break 1; }
$t43 = C1786::f1786($l10, 4, 20);
$l3 = $t43;
} while (false);
do {
$l3 = $l3;
$t44 = ($l3 === 0);
if ($t44) { break 1; }
$t45 = $l3 + 16; $t46 = 4294967295; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 12; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 8; $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 4; $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3; $t54 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
do {
do {
$t55 = $l0 + 544; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l12 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l12 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l8 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l8 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l9 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l9 >= 28);
if ($t58) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t59 = $l8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ($l9 < (unpack('V', $__astroPHP_M, $t59)[1]));
if ($t60) { break 1; }
$t61 = $l8 + 16; $t62 = $l9; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l11 = $l9;
} while (false);
$l8 = $l11;
$l11 = $l8;
do {
$t63 = $l8;
if ($t63) { break 1; }
$t64 = C1786::f1786($l12, 4, 28);
$l11 = $t64;
} while (false);
$l11 = $l11;
$t65 = ($l11 === 0);
if ($t65) { break 1; }
$t66 = $l11 + 24; $t67 = 4294967295; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l11 + 12; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l11 + 8; $t71 = $l7; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l11 + 4; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l11; $t75 = $l4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0 + 548; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l5 = unpack('V', $__astroPHP_M, $t76)[1];
do {
do {
$t77 = $l0 + 544; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l9 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l9 + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l4 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l4 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l8 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l8 >= 28);
if ($t80) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l8 = (($l8 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t81 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l8 < (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
$t83 = $l4 + 16; $t84 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l0 = $l8;
} while (false);
$l4 = $l0;
$l0 = $l4;
do {
$t85 = $l4;
if ($t85) { break 1; }
$t86 = C1786::f1786($l9, 4, 28);
$l0 = $t86;
} while (false);
$l0 = $l0;
$t87 = ($l0 === 0);
if ($t87) { break 1; }
$t88 = $l0 + 24; $t89 = 4294967295; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 20; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 16; $t93 = 1; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
$t94 = $l0 + 12; $t95 = $l3; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 8; $t97 = 0; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
$t98 = $l0 + 4; $t99 = $l5; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0; $t101 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
