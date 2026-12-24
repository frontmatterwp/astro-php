<?php
namespace AstroPHP\Internal\Generated;
final class C790 {
public static function f790($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l16 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = (((((unpack('P', $__astroPHP_M, $t2)[1]) & 0xFFFFFFFF)) & 255) === 27);
if ($t3) { break 1; }
C149::f149($l1, 27);
} while (false);
do {
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l17 = unpack('P', $__astroPHP_M, $t6)[1];
C150::f150($l1, ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF));
} while (false);
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t10 = $l3 + 48; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l17 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l3 + 56; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l17; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
} while (false);
C611::f611(($l3 + 8) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
C614::f614(($l3 + 16) & 0xFFFFFFFF, $l1, 3, 3);
$t17 = $l3 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 44; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l3 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3 + 20; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
do {
$t21 = ($l2 === 0);
if ($t21) { break 1; }
$t22 = (($l5 & 1) === 0);
if ($t22) { break 1; }
$t23 = C662::f662($l8, $l7);
$l9 = $t23;
do {
$t24 = $l1 + 328; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l10 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 320; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l10 !== (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t27 = $l1 + 324; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (((unpack('V', $__astroPHP_M, $t27)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t29 = $l9; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 328; $t31 = ($l10 + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
$l10 = 0;
do {
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = (((((unpack('P', $__astroPHP_M, $t32)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t33) { break 1; }
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l18 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 292; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 548; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l17 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l3 + 56; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 296; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 288; $t43 = $l17; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l1 + 553; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l10 = ord($__astroPHP_M[$t44]);
$t45 = $l1 + 553; $t46 = $l10 & 223; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
C616::f616($l3, $l1);
$t47 = $l3 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l11 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l3; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l12 = ord($__astroPHP_M[$t48]);
$t49 = $l1 + 553; $t50 = $l10; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l1 + 548; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l13 = unpack('V', $__astroPHP_M, $t51)[1];
do {
do {
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l14 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l14 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l9 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l9 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l15 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l15 >= 20);
if ($t55) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l15 = (($l15 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t56 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l15 < (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
$t58 = $l9 + 16; $t59 = $l15; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l10 = $l15;
} while (false);
$l9 = $l10;
$l10 = $l9;
do {
$t60 = $l9;
if ($t60) { break 1; }
$t61 = C1786::f1786($l14, 4, 20);
$l10 = $t61;
} while (false);
$l10 = $l10;
$t62 = ($l10 === 0);
if ($t62) { break 2; }
$t63 = $l10 + 16; $t64 = 4294967295; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l10 + 12; $t66 = $l11; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l10 + 8; $t68 = $l12; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l10 + 4; $t70 = $l13; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l10; $t72 = ($l18 & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l10 = $l10;
} while (false);
$l10 = $l10;
$t73 = $l1 + 288; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$l17 = unpack('P', $__astroPHP_M, $t73)[1];
do {
do {
do {
$t74 = $l1 + 296; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l9 = ((unpack('P', $__astroPHP_M, $t74)[1]) & 0xFFFFFFFF);
$t75 = (($l9 & 255) !== 100);
if ($t75) { break 1; }
$t76 = $l1 + 548; $t77 = __shru64($l17, 32); if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t78 = $l3 + 48; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$l17 = unpack('P', $__astroPHP_M, $t78)[1];
$t79 = $l3 + 56; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$l18 = unpack('P', $__astroPHP_M, $t79)[1];
break 2;
} while (false);
$t80 = (($l9 & 255) !== 134);
if ($t80) { break 2; }
$t81 = $l1 + 548; $t82 = __shru64($l17, 32); if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t83 = $l3 + 48; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$l17 = unpack('P', $__astroPHP_M, $t83)[1];
$t84 = $l3 + 56; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$l18 = unpack('P', $__astroPHP_M, $t84)[1];
} while (false);
$t85 = $l1 + 288; $t86 = $l17; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l1 + 296; $t88 = $l18; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
} while (false);
$l9 = ($l16 & 0xFFFFFFFF);
$t89 = $l1 + 548; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l11 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l1 + 544; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l1 = unpack('V', $__astroPHP_M, $t90)[1];
do {
do {
$t91 = ($l2 === 0);
if ($t91) { break 1; }
do {
do {
$t92 = $l1 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l5 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l5 + 16; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l7 >= 28);
if ($t94) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t95 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ($l7 < (unpack('V', $__astroPHP_M, $t95)[1]));
if ($t96) { break 1; }
$t97 = $l5 + 16; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l2 = $l7;
} while (false);
$l5 = $l2;
$l2 = $l5;
do {
$t99 = $l5;
if ($t99) { break 1; }
$t100 = C1786::f1786($l1, 4, 28);
$l2 = $t100;
} while (false);
$l1 = $l2;
$t101 = ($l1 === 0);
if ($t101) { break 3; }
$t102 = $l1 + 20; $t103 = 4294967295; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l1 + 16; $t105 = $l10; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 12; $t107 = $l6; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 8; $t109 = $l4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1 + 4; $t111 = $l11; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1; $t113 = $l9; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$l1 = $l1;
$l2 = 3;
break 2;
} while (false);
$l2 = 0;
do {
$t114 = ($l5 !== 1);
if ($t114) { break 1; }
do {
do {
$t115 = $l1 + 8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l5 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l5 + 16; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l12 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = ($l12 >= 24);
if ($t117) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l12 = (($l12 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t118 = $l5; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ($l12 < (unpack('V', $__astroPHP_M, $t118)[1]));
if ($t119) { break 1; }
$t120 = $l5 + 16; $t121 = $l12; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$l2 = $l12;
} while (false);
$l5 = $l2;
$l2 = $l5;
do {
$t122 = $l5;
if ($t122) { break 1; }
$t123 = C1786::f1786($l1, 4, 24);
$l2 = $t123;
} while (false);
$l2 = $l2;
$t124 = ($l2 === 0);
if ($t124) { break 3; }
$t125 = $l2 + 4; $t126 = $l7; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l2; $t128 = $l8; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l5 = ($l3 + 28) & 0xFFFFFFFF;
$t129 = $l5; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l2 + 8; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l5 + 8; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$t133 = $l2 + 16; $t134 = unpack('P', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$l2 = $l2;
} while (false);
$l7 = $l2;
do {
do {
$t135 = $l1 + 8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l5 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l5 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l8 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = ($l8 >= 32);
if ($t137) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t138 = $l5; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = ($l8 < (unpack('V', $__astroPHP_M, $t138)[1]));
if ($t139) { break 1; }
$t140 = $l5 + 16; $t141 = $l8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l2 = $l8;
} while (false);
$l5 = $l2;
$l2 = $l5;
do {
$t142 = $l5;
if ($t142) { break 1; }
$t143 = C1786::f1786($l1, 4, 32);
$l2 = $t143;
} while (false);
$l1 = $l2;
$t144 = ($l1 === 0);
if ($t144) { break 2; }
$t145 = $l1 + 24; $t146 = 4294967295; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$t147 = $l1 + 20; $t148 = $l10; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l1 + 16; $t150 = $l6; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l1 + 12; $t152 = $l7; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l1 + 8; $t154 = $l4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l1 + 4; $t156 = $l11; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l1; $t158 = $l9; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$l1 = $l1;
$l2 = 2;
} while (false);
$t159 = $l0 + 4; $t160 = $l1; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l0; $t162 = $l2; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
