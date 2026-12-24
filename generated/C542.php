<?php
namespace AstroPHP\Internal\Generated;
final class C542 {
public static function f542($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l19 = 0;
$l20 = 0;
$l8 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l9 = ord($__astroPHP_M[$t0]);
$t1 = $l0 + 553; $t2 = ((($l3) ? 5 : 1) | (($l4) ? 2 : 0)) | ($l9 & 248); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
C611::f611(($l8 + 24) & 0xFFFFFFFF, $l0);
$t3 = $l8 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l10 = unpack('V', $__astroPHP_M, $t3)[1];
C614::f614(($l8 + 32) & 0xFFFFFFFF, $l0, $l5, $l6);
$t4 = $l8 + 60; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l11 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l8 + 32; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l12 = unpack('V', $__astroPHP_M, $t5)[1];
$l6 = 0;
do {
do {
$t6 = $l0 + 552; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 1);
if ($t7) { break 1; }
$l6 = 0;
$t8 = $l0 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = (((((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t9) { break 1; }
$t10 = $l0 + 288; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l19 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 292; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 548; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C151::f151(($l8 + 64) & 0xFFFFFFFF, $l0);
$t14 = $l8 + 64; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l20 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l8 + 72; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 296; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 288; $t19 = $l20; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 553; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l6 = ord($__astroPHP_M[$t20]);
$t21 = $l0 + 553; $t22 = $l6 & 223; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
C616::f616(($l8 + 16) & 0xFFFFFFFF, $l0);
$t23 = $l8 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l13 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l8 + 16; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l14 = ord($__astroPHP_M[$t24]);
$t25 = $l0 + 553; $t26 = $l6; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l0 + 548; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l15 = unpack('V', $__astroPHP_M, $t27)[1];
do {
do {
$t28 = $l0 + 544; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l16 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l16 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l17 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l17 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l18 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l18 >= 20);
if ($t31) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l18 = (($l18 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t32 = $l17; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l18 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l17 + 16; $t35 = $l18; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l6 = $l18;
} while (false);
$l17 = $l6;
$l6 = $l17;
do {
$t36 = $l17;
if ($t36) { break 1; }
$t37 = C1786::f1786($l16, 4, 20);
$l6 = $t37;
} while (false);
$l6 = $l6;
$t38 = ($l6 === 0);
if ($t38) { break 2; }
$t39 = $l6 + 16; $t40 = 4294967295; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l6 + 12; $t42 = $l13; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l6 + 8; $t44 = $l14; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l6 + 4; $t46 = $l15; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6; $t48 = ($l19 & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l6 = $l6;
} while (false);
$l13 = $l6;
do {
do {
$t49 = (($l5 & 255) === 4);
if ($t49) { break 1; }
$l17 = 0;
$t50 = $l0 + 296; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = (((ord($__astroPHP_M[$t50])) & 255) !== 109);
if ($t51) { break 2; }
} while (false);
$t52 = C609::f609($l0);
$l17 = $t52;
} while (false);
$t53 = $l0 + 553; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 553; $t55 = ((ord($__astroPHP_M[$t53])) & 248) | ($l9 & 7); if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$l6 = $l5 & 255;
do {
do {
do {
do {
do {
$l5 = $l17;
$t56 = $l5;
if ($t56) { break 1; }
$t57 = $l0 + 552; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = ((((int)(($l6 !== 2))) & (ord($__astroPHP_M[$t57]))) === 0);
if ($t58) { break 2; }
} while (false);
$l17 = ((($l8 + 32) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l14 = (1 << ($l6 & 31)) & 0xFFFFFFFF;
$t59 = $l14 & 23;
if ($t59) { break 2; }
$l6 = 2;
$t60 = (($l14 & 40) === 0);
if ($t60) { break 3; }
$l6 = ($l5) ? 0 : 2;
break 3;
} while (false);
$t61 = $l0 + 548; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = C894::f894($l1, unpack('V', $__astroPHP_M, $t61)[1]);
$t63 = C143::f143($l0, $t62);
$l0 = $t63;
break 3;
} while (false);
$l6 = ($l5) ? 1 : 3;
} while (false);
do {
$l14 = $l6;
$t64 = ($l14 <= 1);
if ($t64) { break 1; }
C480::f480($l0);
} while (false);
do {
$t65 = (($l9 & 64) === 0);
if ($t65) { break 1; }
$t66 = ($l5 === 0);
if ($t66) { break 1; }
$t67 = $l7 + 16; if ($t67 < 0 || $t67 + 2 > $__astroPHP_N) __oob($t67);
$t68 = ((((ord($__astroPHP_M[$t67]) | (ord($__astroPHP_M[$t67 + 1]) << 8))) & 1) === 0);
if ($t68) { break 1; }
$t69 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
C1743::f1743(($l8 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t69)[1]);
$t70 = $l8 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l8 + 12; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = C642::f642(unpack('V', $__astroPHP_M, $t70)[1], unpack('V', $__astroPHP_M, $t71)[1]);
$l6 = $t72;
do {
$t73 = $l0 + 328; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l9 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l0 + 320; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l9 !== (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t76 = $l0 + 324; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = (((unpack('V', $__astroPHP_M, $t76)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 328; $t80 = ($l9 + 1) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
do {
$t81 = $l7 + 16; if ($t81 < 0 || $t81 + 2 > $__astroPHP_N) __oob($t81);
$l15 = (ord($__astroPHP_M[$t81]) | (ord($__astroPHP_M[$t81 + 1]) << 8));
$t82 = (($l15 & 61182) === 0);
if ($t82) { break 1; }
C401::f401($l0, $l7, 257, 1);
} while (false);
$t83 = $l0 + 548; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l7 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l0 + 544; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l0 = unpack('V', $__astroPHP_M, $t84)[1];
$l9 = 0;
do {
$t85 = ($l12 !== 1);
if ($t85) { break 1; }
do {
do {
$t86 = $l0 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l6 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l6 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l12 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l12 >= 24);
if ($t88) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l12 = (($l12 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t89 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l12 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l6 + 16; $t92 = $l12; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l9 = $l12;
} while (false);
$l6 = $l9;
$l9 = $l6;
do {
$t93 = $l6;
if ($t93) { break 1; }
$t94 = C1786::f1786($l0, 4, 24);
$l9 = $t94;
} while (false);
$l9 = $l9;
$t95 = ($l9 === 0);
if ($t95) { break 3; }
$t96 = $l17 + 16; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l9 + 16; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l17 + 8; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l9 + 8; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l17; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
$t103 = $l9; $t104 = unpack('P', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$l9 = $l9;
} while (false);
$l17 = $l9;
do {
do {
$t105 = $l0 + 8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l6 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l6 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l12 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l12 >= 72);
if ($t107) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l12 = (($l12 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t108 = $l6; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ($l12 < (unpack('V', $__astroPHP_M, $t108)[1]));
if ($t109) { break 1; }
$t110 = $l6 + 16; $t111 = $l12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l9 = $l12;
} while (false);
$l6 = $l9;
$l9 = $l6;
do {
$t112 = $l6;
if ($t112) { break 1; }
$t113 = C1786::f1786($l0, 4, 72);
$l9 = $t113;
} while (false);
$l0 = $l9;
$t114 = ($l0 === 0);
if ($t114) { break 2; }
$t115 = $l0 + 4; $t116 = $l7; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0; $t118 = $l1; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l0 + 8; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l2 + 8; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l0 + 16; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l2 + 16; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l0 + 24; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l2 + 24; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l0 + 32; $t130 = unpack('V', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 68; $t132 = 0; if ($t131 < 0 || $t131 + 2 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255);
$t133 = $l0 + 67; $t134 = $l15 & 1; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255);
$t135 = $l0 + 66; $t136 = $l3; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
$t137 = $l0 + 65; $t138 = $l4; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255);
$t139 = $l0 + 64; $t140 = $l14; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
$t141 = $l0 + 56; $t142 = 4294967295; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
__st64($__astroPHP_M, $t141, $t142);
$t143 = $l0 + 52; $t144 = $l5; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0 + 48; $t146 = $l13; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 44; $t148 = $l11; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 40; $t150 = $l17; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0 + 36; $t152 = $l10; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l0 = $l0;
} while (false);
$__astroPHP_G0 = ($l8 + 80) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
