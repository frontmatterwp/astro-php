<?php
namespace AstroPHP\Internal\Generated;
final class C808 {
public static function f808($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 72);
if ($t1) { break 1; }
C149::f149($l1, 72);
} while (false);
do {
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l15 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t8 = $l4 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l15 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l15; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C537::f537(($l4 + 32) & 0xFFFFFFFF, $l1);
C611::f611(($l4 + 24) & 0xFFFFFFFF, $l1);
$t14 = $l4 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
do {
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 103);
if ($t16) { break 1; }
C149::f149($l1, 103);
} while (false);
$t17 = $l1 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t20 = $l4 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l15 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 72; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l16 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 296; $t23 = $l16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l15; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
do {
do {
do {
$t26 = (((($l16 & 0xFFFFFFFF)) & 255) === 58);
if ($t26) { break 1; }
C184::f184(($l4 + 16) & 0xFFFFFFFF, $l1);
$t27 = $l4 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l6 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l7 = ord($__astroPHP_M[$t28]);
break 2;
} while (false);
do {
$t29 = $l1 + 298; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) !== 1);
if ($t30) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t31 = $l1 + 292; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 548; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t34 = $l4 + 64; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l16 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l4 + 72; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l17 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 296; $t37 = $l17; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l1 + 288; $t39 = $l16; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$l8 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l6 = ($l15 & 0xFFFFFFFF);
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l7 = unpack('V', $__astroPHP_M, $t40)[1];
do {
$t41 = (((($l17 & 0xFFFFFFFF)) & 255) === 101);
if ($t41) { break 1; }
do {
do {
$t42 = $l7 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l9 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l9 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l10 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l10 >= 12);
if ($t44) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l10 = (($l10 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t45 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l10 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l9 + 16; $t48 = $l10; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l11 = $l10;
} while (false);
$l9 = $l11;
$l11 = $l9;
do {
$t49 = $l9;
if ($t49) { break 1; }
$t50 = C1786::f1786($l7, 4, 12);
$l11 = $t50;
} while (false);
$l7 = $l11;
$t51 = ($l7 === 0);
if ($t51) { break 3; }
$t52 = $l7 + 8; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l7 + 4; $t55 = $l8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l7; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l6 = $l7;
$l7 = 3;
break 2;
} while (false);
$t58 = $l1 + 304; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = ((unpack('V', $__astroPHP_M, $t58)[1]) + $l6) & 0xFFFFFFFF;
$l12 = ($l8 - $l6) & 0xFFFFFFFF;
$t59 = C249::f249($l10, $l12);
$l13 = $t59;
do {
do {
$t60 = $l7 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l9 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l9 + 16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l14 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l14 >= 28);
if ($t62) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l14 = (($l14 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t63 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l14 < (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
$t65 = $l9 + 16; $t66 = $l14; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l11 = $l14;
} while (false);
$l9 = $l11;
$l11 = $l9;
do {
$t67 = $l9;
if ($t67) { break 1; }
$t68 = C1786::f1786($l7, 4, 28);
$l11 = $t68;
} while (false);
$l7 = $l11;
$t69 = ($l7 === 0);
if ($t69) { break 2; }
$t70 = $l7 + 20; $t71 = 4294967295; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l7 + 16; $t73 = $l13; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l7 + 12; $t75 = $l12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l7 + 8; $t77 = $l10; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l7 + 4; $t79 = $l8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l7; $t81 = $l6; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
C766::f766(($l4 + 8) & 0xFFFFFFFF, $l1, $l6, 0, $l7);
$t82 = $l4 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l11 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l4 + 8; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$l9 = ord($__astroPHP_M[$t83]);
$t84 = C777::f777($l1);
$l10 = $t84;
$t85 = $l1 + 548; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l12 = unpack('V', $__astroPHP_M, $t85)[1];
do {
do {
$t86 = $l1 + 544; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l14 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l14 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l8 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l8 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l13 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = ($l13 >= 24);
if ($t89) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l13 = (($l13 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t90 = $l8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = ($l13 < (unpack('V', $__astroPHP_M, $t90)[1]));
if ($t91) { break 1; }
$t92 = $l8 + 16; $t93 = $l13; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$l7 = $l13;
} while (false);
$l8 = $l7;
$l7 = $l8;
do {
$t94 = $l8;
if ($t94) { break 1; }
$t95 = C1786::f1786($l14, 4, 24);
$l7 = $t95;
} while (false);
$l7 = $l7;
$t96 = ($l7 === 0);
if ($t96) { break 2; }
$t97 = $l7 + 20; $t98 = 4294967295; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l7 + 16; $t100 = $l10; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l7 + 12; $t102 = $l11; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l7 + 8; $t104 = $l9; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l7 + 4; $t106 = $l12; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l7; $t108 = $l6; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$l6 = $l7;
$l7 = 32;
} while (false);
$l7 = $l7;
$l6 = $l6;
C480::f480($l1);
$t109 = $l1 + 548; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l8 = unpack('V', $__astroPHP_M, $t109)[1];
do {
$t110 = $l3 + 16; if ($t110 < 0 || $t110 + 2 > $__astroPHP_N) __oob($t110);
$l11 = (ord($__astroPHP_M[$t110]) | (ord($__astroPHP_M[$t110 + 1]) << 8));
$t111 = (($l11 & 61438) === 0);
if ($t111) { break 1; }
C401::f401($l1, $l3, 1, 1);
} while (false);
do {
do {
$t112 = $l1 + 544; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l10 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l10 + 8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l3 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l3 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l9 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l9 >= 60);
if ($t115) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t116 = $l3; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l9 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
$t118 = $l3 + 16; $t119 = $l9; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l1 = $l9;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t120 = $l3;
if ($t120) { break 1; }
$t121 = C1786::f1786($l10, 4, 60);
$l1 = $t121;
} while (false);
$l1 = $l1;
$t122 = ($l1 === 0);
if ($t122) { break 1; }
$t123 = $l1 + 4; $t124 = $l8; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1; $t126 = $l2; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 48; $t128 = 4294967295; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l1 + 44; $t130 = $l6; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l1 + 40; $t132 = $l7; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
$t133 = $l1 + 36; $t134 = $l5; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 56; $t136 = $l11 & 1; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
$t137 = $l4 + 32; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
$t138 = $l1 + 8; $t139 = unpack('P', $__astroPHP_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
__st64($__astroPHP_M, $t138, $t139);
$t140 = $l4 + 40; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
$t141 = $l1 + 16; $t142 = unpack('P', $__astroPHP_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
__st64($__astroPHP_M, $t141, $t142);
$t143 = $l4 + 48; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 24; $t145 = unpack('P', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l4 + 56; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = $l1 + 32; $t148 = unpack('V', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 4; $t150 = $l1; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0; $t152 = 35; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
