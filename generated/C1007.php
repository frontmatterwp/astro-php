<?php
namespace AstroPHP\Internal\Generated;
final class C1007 {
public static function f1007($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 5; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l4 === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 24; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
C983::f983(($l3 + 16) & 0xFFFFFFFF, $l2);
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 8; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l18 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l3; $t23 = $l18; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$l6 = ($l18 & 0xFFFFFFFF);
do {
do {
$t24 = ($l5 === 1);
if ($t24) { break 1; }
do {
do {
$t25 = ($l6 === 4294967295);
if ($t25) { break 1; }
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t26)[1]) === 0));
break 2;
} while (false);
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l6 = (unpack('V', $__astroPHP_M, $t27)[1]) ^ 1;
} while (false);
$l6 = ($l6) ? 1 : $l5;
break 2;
} while (false);
$t28 = (($l3 + ((($l6 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
$t30 = ($l6 !== 4294967295);
if ($t30) { break 1; }
$t31 = $l3 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = unpack('V', $__astroPHP_M, $t31)[1];
if ($t32) { break 1; }
$t33 = $l3; $t34 = 4294967295; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
} while (false);
C984::f984($l3);
$l6 = 1;
} while (false);
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0 + 12; $t42 = $l6; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
break 4;
} while (false);
do {
do {
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t43)[1]) === 4294967295);
if ($t44) { break 1; }
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l6 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l7 = unpack('V', $__astroPHP_M, $t46)[1];
break 2;
} while (false);
do {
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = ((unpack('V', $__astroPHP_M, $t47)[1]) === 1);
if ($t48) { break 1; }
$l6 = 0;
$l7 = 4;
break 2;
} while (false);
$l6 = 1;
$l7 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l8 = $l7;
$l7 = $l6;
do {
do {
$t49 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) === 4294967295);
if ($t50) { break 1; }
$t51 = $l2 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l6 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l9 = unpack('V', $__astroPHP_M, $t52)[1];
break 2;
} while (false);
do {
$t53 = $l2 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ((unpack('V', $__astroPHP_M, $t53)[1]) === 1);
if ($t54) { break 1; }
$l6 = 0;
$l9 = 4;
break 2;
} while (false);
$l6 = 1;
$l9 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l10 = $l9;
do {
do {
$l6 = $l6;
$t55 = ($l7 === $l6);
if ($t55) { break 1; }
$l6 = (((int)(($l7 > $l6))) - ((int)(($l7 < $l6)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l10 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = $l6;
$l6 = $l6;
$l7 = ($l8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l11 = $l11;
do {
$l9 = $l7;
$l12 = (int)(($l8 === $l9));
$t56 = ($l12 === 0);
if ($t56) { break 1; }
$l13 = $l11;
break 3;
} while (false);
$l14 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l13 = (int)(($l10 === $l6));
$t57 = ($l13 === 0);
if ($t57) { break 1; }
$l15 = 1;
$l16 = 0;
break 2;
} while (false);
$t58 = $l14; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l15 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l16 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = (((int)(($l15 > $l16))) - ((int)(($l15 < $l16)))) & 0xFFFFFFFF;
$l16 = (int)(($l15 === $l16));
$l15 = ($l16) ? 4294967294 : $t60;
$l16 = $l16;
} while (false);
$l17 = ($l13) ? $l11 : $l7;
$l11 = $l17;
$l6 = ($l13) ? $l6 : $l7;
$l7 = ($l12) ? $l9 : $l14;
$l13 = $l17;
$l14 = $l15;
$t61 = $l16;
if ($t61) { continue 1; }
break;
}
} while (false);
$l7 = $l13;
$l6 = $l14;
$t62 = ($l8 !== $l9);
if ($t62) { break 1; }
$l6 = (($l10 !== $l7)) ? 4294967295 : 0;
} while (false);
do {
do {
do {
$t63 = $l6 & 255;
if ($t63 === 0) { break 2; } elseif ($t63 === 1) { break 3; } else { break 1; }
} while (false);
$t64 = $l1 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l3 + 24; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l3 + 16; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
C993::f993($l3, $l2, ($l3 + 16) & 0xFFFFFFFF);
do {
do {
$t70 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) === 4294967295);
if ($t71) { break 1; }
$t72 = $l3 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t72)[1]) === 0));
break 2;
} while (false);
$t73 = $l3 + 4; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = (unpack('V', $__astroPHP_M, $t73)[1]) ^ 1;
} while (false);
$t74 = $l3 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l0 + 12; $t81 = ($l6) ? 1 : $l4; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
break 5;
} while (false);
$t82 = 0 + 1105504; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l0 + 8; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = 0 + 1105496; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l0; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
break 3;
} while (false);
$t88 = $l1 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l3 + 24; $t90 = unpack('V', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l3 + 16; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
C995::f995(($l3 + 16) & 0xFFFFFFFF, $l2);
$t94 = $l3 + 24; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l3 + 8; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 16; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$l18 = unpack('P', $__astroPHP_M, $t97)[1];
$t98 = $l3; $t99 = $l18; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$l6 = ($l18 & 0xFFFFFFFF);
do {
do {
$t100 = ($l5 === 1);
if ($t100) { break 1; }
do {
do {
$t101 = ($l6 === 4294967295);
if ($t101) { break 1; }
$t102 = $l3 + 8; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l6 = (int)(((unpack('V', $__astroPHP_M, $t102)[1]) === 0));
break 2;
} while (false);
$t103 = $l3 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l6 = (unpack('V', $__astroPHP_M, $t103)[1]) ^ 1;
} while (false);
$l6 = ($l6) ? 1 : $l5;
break 2;
} while (false);
$t104 = (($l3 + ((($l6 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t105 = 0; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
do {
$t106 = ($l6 !== 4294967295);
if ($t106) { break 1; }
$t107 = $l3 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = unpack('V', $__astroPHP_M, $t107)[1];
if ($t108) { break 1; }
$t109 = $l3; $t110 = 4294967295; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
} while (false);
C984::f984($l3);
$l6 = 1;
} while (false);
$t111 = $l3 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l0 + 8; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$t115 = $l0; $t116 = unpack('P', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
$t117 = $l0 + 12; $t118 = $l6; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
break 3;
} while (false);
$t119 = $l2 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l6 = unpack('V', $__astroPHP_M, $t119)[1];
do {
do {
do {
do {
do {
do {
$t120 = $l2; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ((unpack('V', $__astroPHP_M, $t120)[1]) === 4294967295);
if ($t121) { break 1; }
$t122 = $l2 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l14 = unpack('V', $__astroPHP_M, $t122)[1];
$l9 = $l6;
$l13 = 4294967295;
do {
do {
$t123 = $l6;
if ($t123 === 0) { break 8; } elseif ($t123 === 1) { break 1; } else { break 2; }
} while (false);
$t124 = $l14; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l7 = unpack('V', $__astroPHP_M, $t124)[1];
$l9 = 1;
break 3;
} while (false);
do {
do {
do {
$t125 = $l6;
if ($t125) { break 1; }
$l7 = 4;
$l9 = 0;
break 2;
} while (false);
C87::f87();
do {
$l9 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t126 = C83::f83($l9, 4);
$l7 = $t126;
$t127 = $l7;
if ($t127) { break 1; }
$l7 = $l9;
$l9 = 4;
$l13 = 1;
break 3;
} while (false);
$l7 = $l7;
$l9 = $l6;
} while (false);
$l13 = 0;
} while (false);
$l2 = $l9;
$l9 = $l7;
$t128 = $l13;
if ($t128) { break 3; }
do {
$t129 = $l6;
if ($t129) { break 1; }
$l7 = 0;
break 6;
} while (false);
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t130 = ($l7 === 0);
if ($t130) { break 4; }
__copy($__astroPHP_M, $l9, $l14, $l7);
break 4;
} while (false);
$l7 = $l6;
$t131 = $l2 + 4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l9 = unpack('V', $__astroPHP_M, $t131)[1];
} while (false);
$l13 = 4294967295;
break 4;
} while (false);
C1851::f1851($l2, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l6;
} while (false);
$l9 = $l9;
$l13 = $l2;
} while (false);
$t132 = $l0 + 8; $t133 = $l7; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0 + 4; $t135 = $l9; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l13; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0 + 12; $t139 = $l4; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
} while (false);
$t140 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l6 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = ($l6 === 4294967295);
if ($t141) { break 1; }
$t142 = ($l6 === 0);
if ($t142) { break 1; }
$t143 = $l1 + 4; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
C84::f84(unpack('V', $__astroPHP_M, $t143)[1], ($l6 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
