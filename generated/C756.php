<?php
namespace AstroPHP\Internal\Generated;
final class C756 {
public static function f756($l0, $l1) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l15 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l4 & 255) !== 49);
if ($t2) { break 1; }
do {
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 1);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 48; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l15 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 56; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l15; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
} while (false);
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l5 = ((unpack('P', $__astroPHP_M, $t14)[1]) & 0xFFFFFFFF);
$t15 = (($l5 & 255) !== 27);
if ($t15) { break 1; }
do {
$t16 = $l1 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l15 = unpack('P', $__astroPHP_M, $t18)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t19 = $l1 + 292; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 548; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l15 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 56; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 296; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 288; $t27 = $l15; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
} while (false);
C611::f611(($l2 + 8) & 0xFFFFFFFF, $l1);
$t28 = $l2 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 553; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l7 = ord($__astroPHP_M[$t29]);
$t30 = $l1 + 553; $t31 = $l7 & 223; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
C614::f614(($l2 + 16) & 0xFFFFFFFF, $l1, 3, 3);
$t32 = $l1 + 553; $t33 = $l7; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l15 = unpack('P', $__astroPHP_M, $t34)[1];
$l8 = ($l15 & 0xFFFFFFFF);
$t35 = $l2 + 44; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l9 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 24; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l10 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l2 + 20; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l12 = unpack('V', $__astroPHP_M, $t38)[1];
do {
$t39 = $l1 + 296; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = (((((((unpack('P', $__astroPHP_M, $t39)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t40) { break 1; }
$t41 = $l1 + 298; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41])) & 1) === 0);
if ($t42) { break 1; }
C150::f150($l1, $l8, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t43 = $l1 + 292; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 548; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t46 = $l2 + 48; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l15 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 56; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 296; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l1 + 288; $t51 = $l15; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 553; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l7 = ord($__astroPHP_M[$t52]);
$t53 = $l1 + 553; $t54 = $l7 & 223; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
C616::f616($l2, $l1);
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l13 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l2; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l14 = ord($__astroPHP_M[$t56]);
$t57 = $l1 + 553; $t58 = $l7; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = $l1 + 548; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l7 = unpack('V', $__astroPHP_M, $t59)[1];
do {
do {
do {
$t60 = (($l5 & 255) === 27);
if ($t60) { break 1; }
$t61 = $l1 + 544; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = unpack('V', $__astroPHP_M, $t61)[1];
$l5 = 0;
do {
$t62 = ($l12 !== 1);
if ($t62) { break 1; }
do {
do {
$t63 = $l1 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l12 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l12 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l4 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l4 >= 24);
if ($t65) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l4 = (($l4 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t66 = $l12; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l4 < (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
$t68 = $l12 + 16; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l5 = $l4;
} while (false);
$l12 = $l5;
$l5 = $l12;
do {
$t70 = $l12;
if ($t70) { break 1; }
$t71 = C1786::f1786($l1, 4, 24);
$l5 = $t71;
} while (false);
$l5 = $l5;
$t72 = ($l5 === 0);
if ($t72) { break 3; }
$t73 = $l5 + 4; $t74 = $l10; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l5; $t76 = $l11; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l12 = ($l2 + 28) & 0xFFFFFFFF;
$t77 = $l12; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l5 + 8; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l12 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l5 + 16; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$l5 = $l5;
} while (false);
$l4 = $l5;
do {
do {
$t83 = $l1 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l12 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l12 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l10 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l10 >= 20);
if ($t85) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t86 = $l12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l10 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
$t88 = $l12 + 16; $t89 = $l10; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l5 = $l10;
} while (false);
$l12 = $l5;
$l5 = $l12;
do {
$t90 = $l12;
if ($t90) { break 1; }
$t91 = C1786::f1786($l1, 4, 20);
$l5 = $t91;
} while (false);
$l5 = $l5;
$t92 = ($l5 === 0);
if ($t92) { break 2; }
$t93 = $l5 + 16; $t94 = 4294967295; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 12; $t96 = $l13; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l5 + 8; $t98 = $l14; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l5 + 4; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l5; $t102 = $l8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
do {
do {
$t103 = $l1 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l12 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = $l12 + 16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l13 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = ($l13 >= 32);
if ($t105) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l13 = (($l13 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t106 = $l12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ($l13 < (unpack('V', $__astroPHP_M, $t106)[1]));
if ($t107) { break 1; }
$t108 = $l12 + 16; $t109 = $l13; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l8 = $l13;
} while (false);
$l12 = $l8;
$l8 = $l12;
do {
$t110 = $l12;
if ($t110) { break 1; }
$t111 = C1786::f1786($l1, 4, 32);
$l8 = $t111;
} while (false);
$l1 = $l8;
$t112 = ($l1 === 0);
if ($t112) { break 2; }
$t113 = $l1 + 24; $t114 = 4294967295; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l1 + 20; $t116 = $l5; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l1 + 16; $t118 = $l9; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 12; $t120 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 8; $t122 = $l6; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1 + 4; $t124 = $l7; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1; $t126 = $l3; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$l1 = $l1;
$l5 = 17;
break 3;
} while (false);
do {
$t127 = (($l12 & 1) === 0);
if ($t127) { break 1; }
$t128 = C662::f662($l11, $l10);
$l12 = $t128;
do {
$t129 = $l1 + 328; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l5 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 320; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ($l5 !== (unpack('V', $__astroPHP_M, $t130)[1]));
if ($t131) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t132 = $l1 + 324; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = (((unpack('V', $__astroPHP_M, $t132)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t134 = $l12; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 328; $t136 = ($l5 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
} while (false);
do {
do {
$t137 = $l1 + 544; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l12 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = $l12 + 8; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l5 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = $l5 + 16; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l10 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = ($l10 >= 20);
if ($t140) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t141 = $l5; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = ($l10 < (unpack('V', $__astroPHP_M, $t141)[1]));
if ($t142) { break 1; }
$t143 = $l5 + 16; $t144 = $l10; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l1 = $l10;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t145 = $l5;
if ($t145) { break 1; }
$t146 = C1786::f1786($l12, 4, 20);
$l1 = $t146;
} while (false);
$l5 = $l1;
$t147 = ($l5 === 0);
if ($t147) { break 1; }
$t148 = $l5 + 16; $t149 = 4294967295; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l5 + 12; $t151 = $l13; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l5 + 8; $t153 = $l14; if ($t152 < 0 || $t152 + 1 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255);
$t154 = $l5 + 4; $t155 = $l7; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l5; $t157 = $l8; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
do {
do {
$t158 = $l12 + 8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l8 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l8 + 16; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l13 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = ($l13 >= 32);
if ($t160) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l13 = (($l13 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t161 = $l8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = ($l13 < (unpack('V', $__astroPHP_M, $t161)[1]));
if ($t162) { break 1; }
$t163 = $l8 + 16; $t164 = $l13; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$l1 = $l13;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t165 = $l8;
if ($t165) { break 1; }
$t166 = C1786::f1786($l12, 4, 32);
$l1 = $t166;
} while (false);
$l1 = $l1;
$t167 = ($l1 === 0);
if ($t167) { break 1; }
$t168 = $l1 + 20; $t169 = 4294967295; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
$t170 = $l1 + 16; $t171 = $l5; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l1 + 12; $t173 = $l9; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l1 + 8; $t175 = $l6; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l1 + 4; $t177 = $l7; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l1; $t179 = $l3; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l1 + 28; $t181 = (int)((($l4 & 255) === 49)); if ($t180 < 0 || $t180 + 1 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255);
$l1 = $l1;
$l5 = 16;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t182 = $l0 + 4; $t183 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0; $t185 = $l5; if ($t184 < 0 || $t184 + 1 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
