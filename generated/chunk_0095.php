<?php
namespace AstroPHP\Internal\Generated;
function f2703($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
f2704(($l3 + 56) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t2 = $l3 + 56; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l10 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = ($l10 === 2);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
$t4 = ($l10 !== 1);
if ($t4) { break 1; }
do {
$t5 = $l3 + 64; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l10 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$l6 = ($l10 & 0xFFFFFFFF);
$t7 = $l1 + 44; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 48; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ord($__astroPHP_M[$t8]);
if ($t9) { break 3; }
$t10 = ($l7 < $l6);
if ($t10) { break 1; }
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
do {
do {
$t13 = $l1 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l8 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l5 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 < 12);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l1 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l8, 4, 12);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 10; }
} while (false);
$t23 = $l1 + 8; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 4; $t26 = ($l4 + $l7) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = ($l4 + $l2) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = 10; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
break 12;
} while (false);
$t33 = $l1 + 24; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 20; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
f2700(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$t37 = $l3 + 20; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 255);
if ($t38) { break 4; }
$t39 = $l1 + 52; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l4 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l2 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l1 < 12);
if ($t42) { break 2; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t43 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l1 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 2; }
$t45 = $l2 + 16; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 3;
} while (false);
$t47 = $l1 + 56; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 24; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = ($l4 + (unpack('V', $__astroPHP_M, $t48)[1])) & 0xFFFFFFFF;
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
do {
$t49 = ($l7 < $l6);
if ($t49) { break 1; }
do {
do {
$t50 = $l1 + 52; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l7 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l1 < 12);
if ($t53) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t54 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l1 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l2 + 16; $t57 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 2;
} while (false);
$t58 = f2853($l7, 4, 12);
$l1 = $t58;
$t59 = ($l1 === 0);
if ($t59) { break 8; }
} while (false);
$t60 = $l1 + 8; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 4; $t63 = $l5; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1; $t65 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 4; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = 10; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
break 10;
} while (false);
$t70 = $l3; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 96; $t73 = 14; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 92; $t75 = 1103404; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1058814, ($l3 + 92) & 0xFFFFFFFF);
$t76 = f2632(($l3 + 56) & 0xFFFFFFFF);
$t77 = f2628($t76, $l4, $l5);
$l1 = $t77;
do {
do {
do {
do {
$t78 = $l7;
if ($t78 === 0) { break 2; } elseif ($t78 === 1) { break 3; } else { break 1; }
} while (false);
$t79 = $l3 + 96; $t80 = 7; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 92; $t82 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1057776, ($l3 + 92) & 0xFFFFFFFF);
break 3;
} while (false);
f2667(($l3 + 56) & 0xFFFFFFFF, 1104361, 53);
break 2;
} while (false);
f2667(($l3 + 56) & 0xFFFFFFFF, 1104414, 39);
} while (false);
$t83 = f2765($l1, ($l3 + 56) & 0xFFFFFFFF);
$l1 = $t83;
$t84 = $l0; $t85 = 254; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255);
$t86 = $l0 + 4; $t87 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 9;
} while (false);
$t88 = f2853($l4, 4, 12);
$l1 = $t88;
$t89 = ($l1 === 0);
if ($t89) { break 5; }
} while (false);
$t90 = $l3 + 20; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l1 + 8; $t92 = unpack('V', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 12; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l1; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l0 + 4; $t97 = $l1; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = 5; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
break 7;
} while (false);
f2701(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
$t100 = $l3 + 56; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l5 = unpack('V', $__astroPHP_M, $t100)[1];
do {
$t101 = $l3 + 81; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$l4 = ord($__astroPHP_M[$t101]);
$t102 = ($l4 !== 255);
if ($t102) { break 1; }
$t103 = $l0; $t104 = 254; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l0 + 4; $t106 = $l5; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
break 7;
} while (false);
$t107 = $l3 + 73; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l3 + 37; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l3 + 68; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l3 + 32; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l3 + 60; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$t114 = $l3 + 24; $t115 = unpack('P', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
do {
$t116 = ($l4 === 2);
if ($t116) { break 1; }
$t117 = $l3 + 82; if ($t117 < 0 || $t117 + 2 > $__astroPHP_N) __oob($t117);
$l6 = (ord($__astroPHP_M[$t117]) | (ord($__astroPHP_M[$t117 + 1]) << 8));
do {
do {
$t118 = $l1 + 52; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l7 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l7 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l2 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l2 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l1 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l1 < 28);
if ($t121) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t122 = $l2; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l1 < (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l2 + 16; $t125 = $l1; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 2;
} while (false);
$t126 = f2853($l7, 4, 28);
$l1 = $t126;
$t127 = ($l1 === 0);
if ($t127) { break 5; }
} while (false);
$t128 = $l1; $t129 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 24; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$t131 = $l1 + 4; $t132 = unpack('P', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
$t133 = $l3 + 32; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l1 + 12; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l3 + 37; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l1 + 17; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l1 + 26; $t140 = $l6; if ($t139 < 0 || $t139 + 2 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255);
$t141 = $l1 + 25; $t142 = $l4; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
$t143 = $l0 + 4; $t144 = $l1; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0; $t146 = 6; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
break 7;
} while (false);
f2702(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
$t147 = $l3 + 56; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l4 = unpack('V', $__astroPHP_M, $t147)[1];
do {
$t148 = $l3 + 68; if ($t148 < 0 || $t148 + 1 > $__astroPHP_N) __oob($t148);
$l5 = ord($__astroPHP_M[$t148]);
$t149 = ($l5 !== 254);
if ($t149) { break 1; }
$t150 = $l0; $t151 = 254; if ($t150 < 0 || $t150 + 1 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255);
$t152 = $l0 + 4; $t153 = $l4; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
break 7;
} while (false);
$t154 = $l3 + 69; if ($t154 < 0 || $t154 + 2 > $__astroPHP_N) __oob($t154);
$t155 = $l3 + 52; $t156 = (ord($__astroPHP_M[$t154]) | (ord($__astroPHP_M[$t154 + 1]) << 8)); if ($t155 < 0 || $t155 + 2 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255);
$t157 = $l3 + 71; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$t158 = $l3 + 54; $t159 = ord($__astroPHP_M[$t157]); if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255);
do {
$t160 = ($l5 === 255);
if ($t160) { break 1; }
$t161 = $l3 + 60; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$l10 = unpack('P', $__astroPHP_M, $t161)[1];
do {
do {
$t162 = $l1 + 52; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l6 = unpack('V', $__astroPHP_M, $t162)[1];
$t163 = $l6 + 8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l2 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = $l2 + 16; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l1 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = ($l1 < 16);
if ($t165) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t166 = $l2; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = ($l1 < (unpack('V', $__astroPHP_M, $t166)[1]));
if ($t167) { break 1; }
$t168 = $l2 + 16; $t169 = $l1; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
break 2;
} while (false);
$t170 = f2853($l6, 4, 16);
$l1 = $t170;
$t171 = ($l1 === 0);
if ($t171) { break 5; }
} while (false);
$t172 = $l1 + 12; $t173 = $l5; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255);
$t174 = $l1 + 4; $t175 = $l10; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
__st64($__astroPHP_M, $t174, $t175);
$t176 = $l1; $t177 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l3 + 52; if ($t178 < 0 || $t178 + 2 > $__astroPHP_N) __oob($t178);
$t179 = $l1 + 13; $t180 = (ord($__astroPHP_M[$t178]) | (ord($__astroPHP_M[$t178 + 1]) << 8)); if ($t179 < 0 || $t179 + 2 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255);
$t181 = $l3 + 54; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$t182 = $l1 + 15; $t183 = ord($__astroPHP_M[$t181]); if ($t182 < 0 || $t182 + 1 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255);
$t184 = $l0 + 4; $t185 = $l1; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0; $t187 = 3; if ($t186 < 0 || $t186 + 1 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255);
break 7;
} while (false);
$t188 = $l1 + 50; if ($t188 < 0 || $t188 + 1 > $__astroPHP_N) __oob($t188);
$t189 = ((ord($__astroPHP_M[$t188])) === 0);
if ($t189) { break 5; }
$t190 = f2674($l1, 107);
$t191 = ($t190 === 0);
if ($t191) { break 5; }
f2705(($l3 + 56) & 0xFFFFFFFF, $l1);
$t192 = $l3 + 60; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l4 = unpack('V', $__astroPHP_M, $t192)[1];
$t193 = $l3 + 56; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = ((unpack('V', $__astroPHP_M, $t193)[1]) === 0);
if ($t194) { break 2; }
$t195 = $l0; $t196 = 254; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255);
$t197 = $l0 + 4; $t198 = $l4; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
break 6;
} while (false);
$t199 = $l3 + 64; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l1 = unpack('V', $__astroPHP_M, $t199)[1];
$t200 = $l0; $t201 = 254; if ($t200 < 0 || $t200 + 1 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255);
$t202 = $l0 + 4; $t203 = $l1; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
break 5;
} while (false);
$t204 = ($l4 === 0);
if ($t204) { break 2; }
do {
$t205 = $l3 + 64; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l7 = unpack('V', $__astroPHP_M, $t205)[1];
$t206 = f2617(($l1 + 28) & 0xFFFFFFFF, $l4, $l7);
$t207 = $t206;
if ($t207) { break 1; }
$t208 = $l1 + 28; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l4 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = $l4; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
$l10 = unpack('P', $__astroPHP_M, $t209)[1];
$t210 = $l1 + 32; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l5 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l1 + 40; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$t212 = $l3 + 80; $t213 = unpack('V', $__astroPHP_M, $t211)[1]; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255); $__astroPHP_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroPHP_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroPHP_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l3 + 72; $t215 = $l4; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l3 + 68; $t217 = ((($l4 + $l5) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l3 + 64; $t219 = ($l4 + 8) & 0xFFFFFFFF; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l3 + 56; $t221 = ($l10 ^ -1) & -9187201950435737472; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
f2706($l3, ($l3 + 56) & 0xFFFFFFFF);
$t222 = $l1 + 56; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$l4 = unpack('V', $__astroPHP_M, $t222)[1];
$t223 = $l1 + 24; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$l5 = unpack('V', $__astroPHP_M, $t223)[1];
$t224 = $l3 + 4; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$l6 = unpack('V', $__astroPHP_M, $t224)[1];
$t225 = $l3 + 8; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$l1 = unpack('V', $__astroPHP_M, $t225)[1];
$t226 = $l3 + 96; $t227 = 14; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l3 + 92; $t229 = 1103404; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1058843, ($l3 + 92) & 0xFFFFFFFF);
$t230 = f2632(($l3 + 56) & 0xFFFFFFFF);
$t231 = f2628($t230, ($l4 + $l2) & 0xFFFFFFFF, ($l4 + $l5) & 0xFFFFFFFF);
$l2 = $t231;
do {
do {
$t232 = ($l1 === 0);
if ($t232) { break 1; }
f2611(($l3 + 56) & 0xFFFFFFFF, $l6, $l1, 1103412, 2);
$t233 = $l3 + 108; $t234 = 121; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l3 + 104; $t236 = ($l3 + 56) & 0xFFFFFFFF; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
f2689(($l3 + 92) & 0xFFFFFFFF, 1049575, ($l3 + 104) & 0xFFFFFFFF);
f1769(($l3 + 56) & 0xFFFFFFFF);
$t237 = f2765($l2, ($l3 + 92) & 0xFFFFFFFF);
$l1 = $t237;
break 2;
} while (false);
$t238 = f2633($l2, 1104027, 59);
$l1 = $t238;
} while (false);
$t239 = $l0; $t240 = 254; if ($t239 < 0 || $t239 + 1 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255);
$t241 = $l0 + 4; $t242 = $l1; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
f2666($l3);
break 5;
} while (false);
$t243 = $l1 + 24; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l8 = unpack('V', $__astroPHP_M, $t243)[1];
$t244 = $l1 + 56; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$l5 = unpack('V', $__astroPHP_M, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l9 = unpack('V', $__astroPHP_M, $t245)[1];
$t246 = $l9 + 8; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$l6 = unpack('V', $__astroPHP_M, $t246)[1];
$t247 = $l6 + 16; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l1 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = ($l1 < 16);
if ($t248) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l6; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = ($l1 < (unpack('V', $__astroPHP_M, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l6 + 16; $t252 = $l1; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = f2853($l9, 4, 16);
$l1 = $t253;
$t254 = ($l1 === 0);
if ($t254) { break 2; }
} while (false);
$t255 = $l1 + 12; $t256 = $l7; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255); $__astroPHP_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroPHP_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroPHP_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l1 + 8; $t258 = $l4; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$__astroPHP_M[$t257] = chr($t258 & 255); $__astroPHP_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroPHP_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroPHP_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l1 + 4; $t260 = ($l5 + $l8) & 0xFFFFFFFF; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$__astroPHP_M[$t259] = chr($t260 & 255); $__astroPHP_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroPHP_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroPHP_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l1; $t262 = ($l5 + $l2) & 0xFFFFFFFF; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255); $__astroPHP_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroPHP_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroPHP_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l0 + 4; $t264 = $l1; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$__astroPHP_M[$t263] = chr($t264 & 255); $__astroPHP_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroPHP_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroPHP_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l0; $t266 = 11; if ($t265 < 0 || $t265 + 1 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255);
break 4;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t267 = $l1 + 56; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l4 = unpack('V', $__astroPHP_M, $t267)[1];
$t268 = $l1 + 24; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l1 = unpack('V', $__astroPHP_M, $t268)[1];
$t269 = $l3 + 96; $t270 = 14; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
$t271 = $l3 + 92; $t272 = 1103404; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$__astroPHP_M[$t271] = chr($t272 & 255); $__astroPHP_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroPHP_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroPHP_M[$t271 + 3] = chr(($t272 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1049693, ($l3 + 92) & 0xFFFFFFFF);
$t273 = f2632(($l3 + 56) & 0xFFFFFFFF);
$t274 = f2628($t273, ($l4 + $l2) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t275 = f2633($t274, 1103755, 54);
$l1 = $t275;
$t276 = $l0; $t277 = 254; if ($t276 < 0 || $t276 + 1 > $__astroPHP_N) __oob($t276);
$__astroPHP_M[$t276] = chr($t277 & 255);
$t278 = $l0 + 4; $t279 = $l1; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255); $__astroPHP_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroPHP_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroPHP_M[$t278 + 3] = chr(($t279 >> 24) & 255);
break 2;
} while (false);
$t280 = $l0; $t281 = 255; if ($t280 < 0 || $t280 + 1 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2704($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = $l2 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = (((($l5 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t5) { break 2; }
$l5 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t6 = ($l5 > 9);
if ($t6) { break 2; }
f3028($l2, $l6, 0, 10, 0);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('P', $__astroPHP_M, $t7)[1]) !== 0);
if ($t8) { break 3; }
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l7 = unpack('P', $__astroPHP_M, $t9)[1];
$l6 = __add64($l7, $l5);
$t10 = __ltu64($l6, $l7);
if ($t10) { break 3; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== $l3);
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== $l4);
if ($t14) { break 1; }
$t15 = $l0; $t16 = 0; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
break 3;
} while (false);
$t17 = $l0 + 8; $t18 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l0; $t20 = 1; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
break 2;
} while (false);
$t21 = $l1 + 56; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 24; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = f2732(($l5 + $l4) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF, 1103154, 7);
$l1 = $t23;
$t24 = $l0; $t25 = 2; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0 + 8; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2705($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = f2674($l1, 60);
$t2 = $t1;
if ($t2) { break 1; }
$l1 = 0;
$t3 = $l0 + 4; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 2;
} while (false);
$t5 = $l1 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
f2686(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t6 = $l2 + 48; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l2 + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f2713(unpack('V', $__astroPHP_M, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
f2687($l1);
break 2;
} while (false);
do {
$t11 = f2674($l1, 92);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ord($__astroPHP_M[$t14]);
if ($t15) { break 3; }
f2686(($l2 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 40; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) !== 1);
if ($t17) { break 3; }
$t18 = $l2 + 44; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = f2714($l6);
$t20 = ($t19 === 0);
if ($t20) { break 3; }
f2715(($l2 + 32) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 32; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) !== 1);
if ($t22) { break 3; }
$t23 = $l2 + 36; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = f2716($l7);
$t25 = ($t24 === 0);
if ($t25) { break 3; }
f2687($l1);
f2687($l1);
do {
$l6 = ((((($l6 << (10 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t26 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t26) { break 1; }
$t27 = f2679($l6);
$t28 = $t27;
if ($t28) { break 3; }
} while (false);
$t29 = $l1 + 56; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l1 + 24; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = f2717(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF);
$l6 = $t31;
break 6;
} while (false);
f2718(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t32 = $l2 + 60; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = unpack('V', $__astroPHP_M, $t32)[1];
do {
$t33 = $l2 + 56; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l7;
if ($t34 === 0) { break 5; } elseif ($t34 === 1) { break 1; } elseif ($t34 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t35 = f2713($l6);
$t36 = $t35;
if ($t36) { break 1; }
$t37 = $l1 + 56; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 24; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = f2719(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t38)[1])) & 0xFFFFFFFF);
$l6 = $t39;
break 6;
} while (false);
$t40 = ($l7 === 2);
if ($t40) { break 5; }
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t41 = $l2 + 24; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ((unpack('V', $__astroPHP_M, $t41)[1]) !== 1);
if ($t42) { break 1; }
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = f2720(unpack('V', $__astroPHP_M, $t43)[1]);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
f2687($l1);
continue 2;
} while (false);
$t46 = $l1 + 24; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l7 = unpack('V', $__astroPHP_M, $t46)[1];
do {
$t47 = f2674($l1, 92);
$t48 = $t47;
if ($t48) { break 1; }
$t49 = $l1 + 24; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = unpack('V', $__astroPHP_M, $t49)[1];
do {
$t50 = $l1 + 48; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = ord($__astroPHP_M[$t50]);
if ($t51) { break 1; }
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ((unpack('V', $__astroPHP_M, $t52)[1]) !== 1);
if ($t53) { break 1; }
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l6 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = f2714($l6);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
f2715(($l2 + 8) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) !== 1);
if ($t58) { break 1; }
$t59 = $l2 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l7 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = f2716($l7);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
f2687($l1);
f2687($l1);
do {
$l6 = ((((($l6 << (10 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t62 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t62) { break 1; }
$t63 = f2680($l6);
$t64 = $t63;
if ($t64) { continue 4; }
} while (false);
$t65 = $l1 + 56; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l6 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1 + 24; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = f2717(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t66)[1])) & 0xFFFFFFFF);
$l6 = $t67;
break 7;
} while (false);
f2688($l2, $l1, $l4, $l5);
$t68 = $l2 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l6 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l7 = unpack('V', $__astroPHP_M, $t69)[1];
do {
$t70 = f2674($l1, 62);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = $l1 + 24; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l5 = unpack('V', $__astroPHP_M, $t72)[1];
break 4;
} while (false);
$t73 = $l0 + 4; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 8; $t76 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l1 = 0;
break 7;
} while (false);
f2718(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t77 = $l2 + 60; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l6 = unpack('V', $__astroPHP_M, $t77)[1];
do {
$t78 = $l2 + 56; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l5 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l5;
if ($t79 === 0) { break 4; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t80 = f2720($l6);
$t81 = $t80;
if ($t81) { break 1; }
$t82 = $l1 + 56; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l6 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 24; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = f2719(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t83)[1])) & 0xFFFFFFFF);
$l6 = $t84;
break 6;
} while (false);
$t85 = ($l5 !== 2);
if ($t85) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = $l1 + 56; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l1 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = f2698(($l1 + $l3) & 0xFFFFFFFF, ($l1 + $l5) & 0xFFFFFFFF, 1103068, 20);
$t88 = $l0 + 4; $t89 = $t87; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l1 = 1;
break 4;
} while (false);
$t90 = $l1 + 56; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l6 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l1 + 24; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = f2719(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t91)[1])) & 0xFFFFFFFF);
$l6 = $t92;
break 2;
} while (false);
$t93 = $l1 + 56; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l6 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l1 + 24; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = f2719(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroPHP_M, $t94)[1])) & 0xFFFFFFFF);
$l6 = $t95;
} while (false);
$t96 = $l0 + 4; $t97 = $l6; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l1 = 1;
} while (false);
$t98 = $l0; $t99 = $l1; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2706($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2655(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + 1) & 0xFFFFFFFF;
$l5 = ($l5) ? $l5 : 4294967295;
f2536($l2, (($l5 > 4)) ? $l5 : 4, 4, 8);
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 4; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 28; $t11 = 1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 24; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 20; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 56; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 48; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 40; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l2 + 32; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
f2654(($l2 + 20) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t28 = $l2 + 28; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 8; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 20; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l0; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
break 2;
} while (false);
$t34 = $l0 + 8; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 17179869184; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2707($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = f2674($l1, 91);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 25; $t4 = 2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
break 2;
} while (false);
$t5 = f2674($l1, 94);
$l4 = $t5;
f2724(($l2 + 12) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l6 = ord($__astroPHP_M[$t7]);
$t8 = ($l6 === 255);
if ($t8) { break 1; }
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 40; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l8 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 32; $t14 = $l8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l2 + 12; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 16; $t18 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2 + 24; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
$t21 = f2674($l1, 93);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = $l1 + 56; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = f2698(($l5 + $l3) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF, 1103130, 15);
$l1 = $t25;
$t26 = $l0 + 25; $t27 = 255; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l0; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 3;
} while (false);
$t30 = $l1 + 56; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 24; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = ($l7 + (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$l3 = ($l7 + $l3) & 0xFFFFFFFF;
do {
$t32 = f2730($l6, ($l2 + 12) & 0xFFFFFFFF);
$l7 = $t32;
$t33 = $l4 & $l7;
if ($t33) { break 1; }
$t34 = $l2 + 40; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 20; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 12; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l0 + 26; $t41 = $l6; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l0 + 25; $t43 = $l7; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 24; $t45 = $l4; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l0 + 8; $t47 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
$t52 = $l2 + 60; $t53 = 14; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 56; $t55 = 1103404; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
f2689(($l2 + 44) & 0xFFFFFFFF, 1049636, ($l2 + 56) & 0xFFFFFFFF);
$t56 = f2632(($l2 + 44) & 0xFFFFFFFF);
$t57 = f2628($t56, $l3, $l1);
$t58 = f2633($t57, 1103951, 76);
$l1 = $t58;
$t59 = $l0 + 25; $t60 = 255; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l0; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
$t63 = $l0 + 25; $t64 = 255; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l0; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2708($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l5 = 0;
$l6 = 28;
do {
do {
$t2 = f2674($l1, 40);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = f2674($l1, 63);
$t5 = $t4;
if ($t5) { break 1; }
$l5 = 0;
break 2;
} while (false);
f2705(($l2 + 8) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 1; }
do {
$t9 = ($l5 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
break 3;
} while (false);
$t11 = $l1 + 24; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 20; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l5 = 0;
break 3;
} while (false);
$l1 = 1;
$l6 = 4;
break 3;
} while (false);
f2697(($l2 + 8) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
do {
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l8 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l8;
if ($t17) { break 1; }
$l1 = 1;
$l6 = 4;
$l5 = $l3;
break 3;
} while (false);
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2 + 28; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 40; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l9 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = f2674($l1, 41);
$l10 = $t25;
$t26 = $l1 + 56; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l11 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 24; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l12 = ($l11 + (unpack('V', $__astroPHP_M, $t27)[1])) & 0xFFFFFFFF;
$l4 = ($l11 + $l4) & 0xFFFFFFFF;
do {
$t28 = $l10;
if ($t28) { break 1; }
$l1 = 1;
$l6 = 4;
$t29 = f2698($l4, $l12, 1103115, 15);
$l5 = $t29;
break 3;
} while (false);
$t30 = $l2 + 40; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 40; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 32; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 32; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l0 + 24; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 20; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 16; $t41 = $l7; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 12; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 8; $t45 = $l12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 4; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = 0;
$l5 = $l8;
break 2;
} while (false);
$l1 = 0;
} while (false);
$t48 = $l0; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = (($l0 + $l6) & 0xFFFFFFFF); $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

