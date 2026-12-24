<?php
namespace AstroValidation;
function f2703($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
f2704(($l3 + 56) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t2 = $l3 + 56; if ($t2 + 8 > $__hbN) __oob($t2);
$l10 = unpack('P', $__hbM, $t2)[1];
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
$t5 = $l3 + 64; if ($t5 + 8 > $__hbN) __oob($t5);
$l10 = unpack('P', $__hbM, $t5)[1];
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$l6 = ($l10 & 0xFFFFFFFF);
$t7 = $l1 + 44; if ($t7 + 4 > $__hbN) __oob($t7);
$l7 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 48; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ord($__hbM[$t8]);
if ($t9) { break 3; }
$t10 = ($l7 < $l6);
if ($t10) { break 1; }
$t11 = $l1 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$t12 = $l1 + 56; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
do {
do {
$t13 = $l1 + 52; if ($t13 + 4 > $__hbN) __oob($t13);
$l8 = unpack('V', $__hbM, $t13)[1];
$t14 = $l8 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
$t15 = $l5 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l1 < 12);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l1 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l8, 4, 12);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 10; }
} while (false);
$t23 = $l1 + 8; $t24 = $l6; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 4; $t26 = ($l4 + $l7) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = ($l4 + $l2) & 0xFFFFFFFF; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = 10; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
break 12;
} while (false);
$t33 = $l1 + 24; $t34 = $l4; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 20; $t36 = $l5; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
f2700(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$t37 = $l3 + 20; if ($t37 + 1 > $__hbN) __oob($t37);
$t38 = ((ord($__hbM[$t37])) === 255);
if ($t38) { break 4; }
$t39 = $l1 + 52; if ($t39 + 4 > $__hbN) __oob($t39);
$l4 = unpack('V', $__hbM, $t39)[1];
$t40 = $l4 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$l2 = unpack('V', $__hbM, $t40)[1];
$t41 = $l2 + 16; if ($t41 + 4 > $__hbN) __oob($t41);
$l1 = unpack('V', $__hbM, $t41)[1];
$t42 = ($l1 < 12);
if ($t42) { break 2; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t43 = $l2; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = ($l1 < (unpack('V', $__hbM, $t43)[1]));
if ($t44) { break 2; }
$t45 = $l2 + 16; $t46 = $l1; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
break 3;
} while (false);
$t47 = $l1 + 56; if ($t47 + 4 > $__hbN) __oob($t47);
$l4 = unpack('V', $__hbM, $t47)[1];
$t48 = $l1 + 24; if ($t48 + 4 > $__hbN) __oob($t48);
$l5 = ($l4 + (unpack('V', $__hbM, $t48)[1])) & 0xFFFFFFFF;
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
do {
$t49 = ($l7 < $l6);
if ($t49) { break 1; }
do {
do {
$t50 = $l1 + 52; if ($t50 + 4 > $__hbN) __oob($t50);
$l7 = unpack('V', $__hbM, $t50)[1];
$t51 = $l7 + 8; if ($t51 + 4 > $__hbN) __oob($t51);
$l2 = unpack('V', $__hbM, $t51)[1];
$t52 = $l2 + 16; if ($t52 + 4 > $__hbN) __oob($t52);
$l1 = unpack('V', $__hbM, $t52)[1];
$t53 = ($l1 < 12);
if ($t53) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t54 = $l2; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = ($l1 < (unpack('V', $__hbM, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l2 + 16; $t57 = $l1; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
break 2;
} while (false);
$t58 = f2853($l7, 4, 12);
$l1 = $t58;
$t59 = ($l1 === 0);
if ($t59) { break 8; }
} while (false);
$t60 = $l1 + 8; $t61 = $l6; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 4; $t63 = $l5; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1; $t65 = $l4; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 4; $t67 = $l1; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = 10; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
break 10;
} while (false);
$t70 = $l3; $t71 = $l7; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 96; $t73 = 14; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 92; $t75 = 1106860; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1062259, ($l3 + 92) & 0xFFFFFFFF);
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
$t79 = $l3 + 96; $t80 = 7; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 92; $t82 = $l3; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1061221, ($l3 + 92) & 0xFFFFFFFF);
break 3;
} while (false);
f2667(($l3 + 56) & 0xFFFFFFFF, 1107817, 53);
break 2;
} while (false);
f2667(($l3 + 56) & 0xFFFFFFFF, 1107870, 39);
} while (false);
$t83 = f2765($l1, ($l3 + 56) & 0xFFFFFFFF);
$l1 = $t83;
$t84 = $l0; $t85 = 254; if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l0 + 4; $t87 = $l1; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
break 9;
} while (false);
$t88 = f2853($l4, 4, 12);
$l1 = $t88;
$t89 = ($l1 === 0);
if ($t89) { break 5; }
} while (false);
$t90 = $l3 + 20; if ($t90 + 4 > $__hbN) __oob($t90);
$t91 = $l1 + 8; $t92 = unpack('V', $__hbM, $t90)[1]; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 12; if ($t93 + 8 > $__hbN) __oob($t93);
$t94 = $l1; $t95 = unpack('P', $__hbM, $t93)[1]; if ($t94 + 8 > $__hbN) __oob($t94);
__st64($__hbM, $t94, $t95);
$t96 = $l0 + 4; $t97 = $l1; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = 5; if ($t98 + 1 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255);
break 7;
} while (false);
f2701(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
$t100 = $l3 + 56; if ($t100 + 4 > $__hbN) __oob($t100);
$l5 = unpack('V', $__hbM, $t100)[1];
do {
$t101 = $l3 + 81; if ($t101 + 1 > $__hbN) __oob($t101);
$l4 = ord($__hbM[$t101]);
$t102 = ($l4 !== 255);
if ($t102) { break 1; }
$t103 = $l0; $t104 = 254; if ($t103 + 1 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255);
$t105 = $l0 + 4; $t106 = $l5; if ($t105 + 4 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255); $__hbM[$t105 + 1] = chr(($t106 >> 8) & 255); $__hbM[$t105 + 2] = chr(($t106 >> 16) & 255); $__hbM[$t105 + 3] = chr(($t106 >> 24) & 255);
break 7;
} while (false);
$t107 = $l3 + 73; if ($t107 + 8 > $__hbN) __oob($t107);
$t108 = $l3 + 37; $t109 = unpack('P', $__hbM, $t107)[1]; if ($t108 + 8 > $__hbN) __oob($t108);
__st64($__hbM, $t108, $t109);
$t110 = $l3 + 68; if ($t110 + 8 > $__hbN) __oob($t110);
$t111 = $l3 + 32; $t112 = unpack('P', $__hbM, $t110)[1]; if ($t111 + 8 > $__hbN) __oob($t111);
__st64($__hbM, $t111, $t112);
$t113 = $l3 + 60; if ($t113 + 8 > $__hbN) __oob($t113);
$t114 = $l3 + 24; $t115 = unpack('P', $__hbM, $t113)[1]; if ($t114 + 8 > $__hbN) __oob($t114);
__st64($__hbM, $t114, $t115);
do {
$t116 = ($l4 === 2);
if ($t116) { break 1; }
$t117 = $l3 + 82; if ($t117 + 2 > $__hbN) __oob($t117);
$l6 = (ord($__hbM[$t117]) | (ord($__hbM[$t117 + 1]) << 8));
do {
do {
$t118 = $l1 + 52; if ($t118 + 4 > $__hbN) __oob($t118);
$l7 = unpack('V', $__hbM, $t118)[1];
$t119 = $l7 + 8; if ($t119 + 4 > $__hbN) __oob($t119);
$l2 = unpack('V', $__hbM, $t119)[1];
$t120 = $l2 + 16; if ($t120 + 4 > $__hbN) __oob($t120);
$l1 = unpack('V', $__hbM, $t120)[1];
$t121 = ($l1 < 28);
if ($t121) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t122 = $l2; if ($t122 + 4 > $__hbN) __oob($t122);
$t123 = ($l1 < (unpack('V', $__hbM, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l2 + 16; $t125 = $l1; if ($t124 + 4 > $__hbN) __oob($t124);
$__hbM[$t124] = chr($t125 & 255); $__hbM[$t124 + 1] = chr(($t125 >> 8) & 255); $__hbM[$t124 + 2] = chr(($t125 >> 16) & 255); $__hbM[$t124 + 3] = chr(($t125 >> 24) & 255);
break 2;
} while (false);
$t126 = f2853($l7, 4, 28);
$l1 = $t126;
$t127 = ($l1 === 0);
if ($t127) { break 5; }
} while (false);
$t128 = $l1; $t129 = $l5; if ($t128 + 4 > $__hbN) __oob($t128);
$__hbM[$t128] = chr($t129 & 255); $__hbM[$t128 + 1] = chr(($t129 >> 8) & 255); $__hbM[$t128 + 2] = chr(($t129 >> 16) & 255); $__hbM[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 24; if ($t130 + 8 > $__hbN) __oob($t130);
$t131 = $l1 + 4; $t132 = unpack('P', $__hbM, $t130)[1]; if ($t131 + 8 > $__hbN) __oob($t131);
__st64($__hbM, $t131, $t132);
$t133 = $l3 + 32; if ($t133 + 8 > $__hbN) __oob($t133);
$t134 = $l1 + 12; $t135 = unpack('P', $__hbM, $t133)[1]; if ($t134 + 8 > $__hbN) __oob($t134);
__st64($__hbM, $t134, $t135);
$t136 = $l3 + 37; if ($t136 + 8 > $__hbN) __oob($t136);
$t137 = $l1 + 17; $t138 = unpack('P', $__hbM, $t136)[1]; if ($t137 + 8 > $__hbN) __oob($t137);
__st64($__hbM, $t137, $t138);
$t139 = $l1 + 26; $t140 = $l6; if ($t139 + 2 > $__hbN) __oob($t139);
$__hbM[$t139] = chr($t140 & 255); $__hbM[$t139 + 1] = chr(($t140 >> 8) & 255);
$t141 = $l1 + 25; $t142 = $l4; if ($t141 + 1 > $__hbN) __oob($t141);
$__hbM[$t141] = chr($t142 & 255);
$t143 = $l0 + 4; $t144 = $l1; if ($t143 + 4 > $__hbN) __oob($t143);
$__hbM[$t143] = chr($t144 & 255); $__hbM[$t143 + 1] = chr(($t144 >> 8) & 255); $__hbM[$t143 + 2] = chr(($t144 >> 16) & 255); $__hbM[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0; $t146 = 6; if ($t145 + 1 > $__hbN) __oob($t145);
$__hbM[$t145] = chr($t146 & 255);
break 7;
} while (false);
f2702(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
$t147 = $l3 + 56; if ($t147 + 4 > $__hbN) __oob($t147);
$l4 = unpack('V', $__hbM, $t147)[1];
do {
$t148 = $l3 + 68; if ($t148 + 1 > $__hbN) __oob($t148);
$l5 = ord($__hbM[$t148]);
$t149 = ($l5 !== 254);
if ($t149) { break 1; }
$t150 = $l0; $t151 = 254; if ($t150 + 1 > $__hbN) __oob($t150);
$__hbM[$t150] = chr($t151 & 255);
$t152 = $l0 + 4; $t153 = $l4; if ($t152 + 4 > $__hbN) __oob($t152);
$__hbM[$t152] = chr($t153 & 255); $__hbM[$t152 + 1] = chr(($t153 >> 8) & 255); $__hbM[$t152 + 2] = chr(($t153 >> 16) & 255); $__hbM[$t152 + 3] = chr(($t153 >> 24) & 255);
break 7;
} while (false);
$t154 = $l3 + 69; if ($t154 + 2 > $__hbN) __oob($t154);
$t155 = $l3 + 52; $t156 = (ord($__hbM[$t154]) | (ord($__hbM[$t154 + 1]) << 8)); if ($t155 + 2 > $__hbN) __oob($t155);
$__hbM[$t155] = chr($t156 & 255); $__hbM[$t155 + 1] = chr(($t156 >> 8) & 255);
$t157 = $l3 + 71; if ($t157 + 1 > $__hbN) __oob($t157);
$t158 = $l3 + 54; $t159 = ord($__hbM[$t157]); if ($t158 + 1 > $__hbN) __oob($t158);
$__hbM[$t158] = chr($t159 & 255);
do {
$t160 = ($l5 === 255);
if ($t160) { break 1; }
$t161 = $l3 + 60; if ($t161 + 8 > $__hbN) __oob($t161);
$l10 = unpack('P', $__hbM, $t161)[1];
do {
do {
$t162 = $l1 + 52; if ($t162 + 4 > $__hbN) __oob($t162);
$l6 = unpack('V', $__hbM, $t162)[1];
$t163 = $l6 + 8; if ($t163 + 4 > $__hbN) __oob($t163);
$l2 = unpack('V', $__hbM, $t163)[1];
$t164 = $l2 + 16; if ($t164 + 4 > $__hbN) __oob($t164);
$l1 = unpack('V', $__hbM, $t164)[1];
$t165 = ($l1 < 16);
if ($t165) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t166 = $l2; if ($t166 + 4 > $__hbN) __oob($t166);
$t167 = ($l1 < (unpack('V', $__hbM, $t166)[1]));
if ($t167) { break 1; }
$t168 = $l2 + 16; $t169 = $l1; if ($t168 + 4 > $__hbN) __oob($t168);
$__hbM[$t168] = chr($t169 & 255); $__hbM[$t168 + 1] = chr(($t169 >> 8) & 255); $__hbM[$t168 + 2] = chr(($t169 >> 16) & 255); $__hbM[$t168 + 3] = chr(($t169 >> 24) & 255);
break 2;
} while (false);
$t170 = f2853($l6, 4, 16);
$l1 = $t170;
$t171 = ($l1 === 0);
if ($t171) { break 5; }
} while (false);
$t172 = $l1 + 12; $t173 = $l5; if ($t172 + 1 > $__hbN) __oob($t172);
$__hbM[$t172] = chr($t173 & 255);
$t174 = $l1 + 4; $t175 = $l10; if ($t174 + 8 > $__hbN) __oob($t174);
__st64($__hbM, $t174, $t175);
$t176 = $l1; $t177 = $l4; if ($t176 + 4 > $__hbN) __oob($t176);
$__hbM[$t176] = chr($t177 & 255); $__hbM[$t176 + 1] = chr(($t177 >> 8) & 255); $__hbM[$t176 + 2] = chr(($t177 >> 16) & 255); $__hbM[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l3 + 52; if ($t178 + 2 > $__hbN) __oob($t178);
$t179 = $l1 + 13; $t180 = (ord($__hbM[$t178]) | (ord($__hbM[$t178 + 1]) << 8)); if ($t179 + 2 > $__hbN) __oob($t179);
$__hbM[$t179] = chr($t180 & 255); $__hbM[$t179 + 1] = chr(($t180 >> 8) & 255);
$t181 = $l3 + 54; if ($t181 + 1 > $__hbN) __oob($t181);
$t182 = $l1 + 15; $t183 = ord($__hbM[$t181]); if ($t182 + 1 > $__hbN) __oob($t182);
$__hbM[$t182] = chr($t183 & 255);
$t184 = $l0 + 4; $t185 = $l1; if ($t184 + 4 > $__hbN) __oob($t184);
$__hbM[$t184] = chr($t185 & 255); $__hbM[$t184 + 1] = chr(($t185 >> 8) & 255); $__hbM[$t184 + 2] = chr(($t185 >> 16) & 255); $__hbM[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0; $t187 = 3; if ($t186 + 1 > $__hbN) __oob($t186);
$__hbM[$t186] = chr($t187 & 255);
break 7;
} while (false);
$t188 = $l1 + 50; if ($t188 + 1 > $__hbN) __oob($t188);
$t189 = ((ord($__hbM[$t188])) === 0);
if ($t189) { break 5; }
$t190 = f2674($l1, 107);
$t191 = ($t190 === 0);
if ($t191) { break 5; }
f2705(($l3 + 56) & 0xFFFFFFFF, $l1);
$t192 = $l3 + 60; if ($t192 + 4 > $__hbN) __oob($t192);
$l4 = unpack('V', $__hbM, $t192)[1];
$t193 = $l3 + 56; if ($t193 + 4 > $__hbN) __oob($t193);
$t194 = ((unpack('V', $__hbM, $t193)[1]) === 0);
if ($t194) { break 2; }
$t195 = $l0; $t196 = 254; if ($t195 + 1 > $__hbN) __oob($t195);
$__hbM[$t195] = chr($t196 & 255);
$t197 = $l0 + 4; $t198 = $l4; if ($t197 + 4 > $__hbN) __oob($t197);
$__hbM[$t197] = chr($t198 & 255); $__hbM[$t197 + 1] = chr(($t198 >> 8) & 255); $__hbM[$t197 + 2] = chr(($t198 >> 16) & 255); $__hbM[$t197 + 3] = chr(($t198 >> 24) & 255);
break 6;
} while (false);
$t199 = $l3 + 64; if ($t199 + 4 > $__hbN) __oob($t199);
$l1 = unpack('V', $__hbM, $t199)[1];
$t200 = $l0; $t201 = 254; if ($t200 + 1 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255);
$t202 = $l0 + 4; $t203 = $l1; if ($t202 + 4 > $__hbN) __oob($t202);
$__hbM[$t202] = chr($t203 & 255); $__hbM[$t202 + 1] = chr(($t203 >> 8) & 255); $__hbM[$t202 + 2] = chr(($t203 >> 16) & 255); $__hbM[$t202 + 3] = chr(($t203 >> 24) & 255);
break 5;
} while (false);
$t204 = ($l4 === 0);
if ($t204) { break 2; }
do {
$t205 = $l3 + 64; if ($t205 + 4 > $__hbN) __oob($t205);
$l7 = unpack('V', $__hbM, $t205)[1];
$t206 = f2617(($l1 + 28) & 0xFFFFFFFF, $l4, $l7);
$t207 = $t206;
if ($t207) { break 1; }
$t208 = $l1 + 28; if ($t208 + 4 > $__hbN) __oob($t208);
$l4 = unpack('V', $__hbM, $t208)[1];
$t209 = $l4; if ($t209 + 8 > $__hbN) __oob($t209);
$l10 = unpack('P', $__hbM, $t209)[1];
$t210 = $l1 + 32; if ($t210 + 4 > $__hbN) __oob($t210);
$l5 = unpack('V', $__hbM, $t210)[1];
$t211 = $l1 + 40; if ($t211 + 4 > $__hbN) __oob($t211);
$t212 = $l3 + 80; $t213 = unpack('V', $__hbM, $t211)[1]; if ($t212 + 4 > $__hbN) __oob($t212);
$__hbM[$t212] = chr($t213 & 255); $__hbM[$t212 + 1] = chr(($t213 >> 8) & 255); $__hbM[$t212 + 2] = chr(($t213 >> 16) & 255); $__hbM[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l3 + 72; $t215 = $l4; if ($t214 + 4 > $__hbN) __oob($t214);
$__hbM[$t214] = chr($t215 & 255); $__hbM[$t214 + 1] = chr(($t215 >> 8) & 255); $__hbM[$t214 + 2] = chr(($t215 >> 16) & 255); $__hbM[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l3 + 68; $t217 = ((($l4 + $l5) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t216 + 4 > $__hbN) __oob($t216);
$__hbM[$t216] = chr($t217 & 255); $__hbM[$t216 + 1] = chr(($t217 >> 8) & 255); $__hbM[$t216 + 2] = chr(($t217 >> 16) & 255); $__hbM[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l3 + 64; $t219 = ($l4 + 8) & 0xFFFFFFFF; if ($t218 + 4 > $__hbN) __oob($t218);
$__hbM[$t218] = chr($t219 & 255); $__hbM[$t218 + 1] = chr(($t219 >> 8) & 255); $__hbM[$t218 + 2] = chr(($t219 >> 16) & 255); $__hbM[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l3 + 56; $t221 = ($l10 ^ -1) & -9187201950435737472; if ($t220 + 8 > $__hbN) __oob($t220);
__st64($__hbM, $t220, $t221);
f2706($l3, ($l3 + 56) & 0xFFFFFFFF);
$t222 = $l1 + 56; if ($t222 + 4 > $__hbN) __oob($t222);
$l4 = unpack('V', $__hbM, $t222)[1];
$t223 = $l1 + 24; if ($t223 + 4 > $__hbN) __oob($t223);
$l5 = unpack('V', $__hbM, $t223)[1];
$t224 = $l3 + 4; if ($t224 + 4 > $__hbN) __oob($t224);
$l6 = unpack('V', $__hbM, $t224)[1];
$t225 = $l3 + 8; if ($t225 + 4 > $__hbN) __oob($t225);
$l1 = unpack('V', $__hbM, $t225)[1];
$t226 = $l3 + 96; $t227 = 14; if ($t226 + 4 > $__hbN) __oob($t226);
$__hbM[$t226] = chr($t227 & 255); $__hbM[$t226 + 1] = chr(($t227 >> 8) & 255); $__hbM[$t226 + 2] = chr(($t227 >> 16) & 255); $__hbM[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l3 + 92; $t229 = 1106860; if ($t228 + 4 > $__hbN) __oob($t228);
$__hbM[$t228] = chr($t229 & 255); $__hbM[$t228 + 1] = chr(($t229 >> 8) & 255); $__hbM[$t228 + 2] = chr(($t229 >> 16) & 255); $__hbM[$t228 + 3] = chr(($t229 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1062288, ($l3 + 92) & 0xFFFFFFFF);
$t230 = f2632(($l3 + 56) & 0xFFFFFFFF);
$t231 = f2628($t230, ($l4 + $l2) & 0xFFFFFFFF, ($l4 + $l5) & 0xFFFFFFFF);
$l2 = $t231;
do {
do {
$t232 = ($l1 === 0);
if ($t232) { break 1; }
f2611(($l3 + 56) & 0xFFFFFFFF, $l6, $l1, 1106868, 2);
$t233 = $l3 + 108; $t234 = 121; if ($t233 + 4 > $__hbN) __oob($t233);
$__hbM[$t233] = chr($t234 & 255); $__hbM[$t233 + 1] = chr(($t234 >> 8) & 255); $__hbM[$t233 + 2] = chr(($t234 >> 16) & 255); $__hbM[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l3 + 104; $t236 = ($l3 + 56) & 0xFFFFFFFF; if ($t235 + 4 > $__hbN) __oob($t235);
$__hbM[$t235] = chr($t236 & 255); $__hbM[$t235 + 1] = chr(($t236 >> 8) & 255); $__hbM[$t235 + 2] = chr(($t236 >> 16) & 255); $__hbM[$t235 + 3] = chr(($t236 >> 24) & 255);
f2689(($l3 + 92) & 0xFFFFFFFF, 1049575, ($l3 + 104) & 0xFFFFFFFF);
f1769(($l3 + 56) & 0xFFFFFFFF);
$t237 = f2765($l2, ($l3 + 92) & 0xFFFFFFFF);
$l1 = $t237;
break 2;
} while (false);
$t238 = f2633($l2, 1107483, 59);
$l1 = $t238;
} while (false);
$t239 = $l0; $t240 = 254; if ($t239 + 1 > $__hbN) __oob($t239);
$__hbM[$t239] = chr($t240 & 255);
$t241 = $l0 + 4; $t242 = $l1; if ($t241 + 4 > $__hbN) __oob($t241);
$__hbM[$t241] = chr($t242 & 255); $__hbM[$t241 + 1] = chr(($t242 >> 8) & 255); $__hbM[$t241 + 2] = chr(($t242 >> 16) & 255); $__hbM[$t241 + 3] = chr(($t242 >> 24) & 255);
f2666($l3);
break 5;
} while (false);
$t243 = $l1 + 24; if ($t243 + 4 > $__hbN) __oob($t243);
$l8 = unpack('V', $__hbM, $t243)[1];
$t244 = $l1 + 56; if ($t244 + 4 > $__hbN) __oob($t244);
$l5 = unpack('V', $__hbM, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 + 4 > $__hbN) __oob($t245);
$l9 = unpack('V', $__hbM, $t245)[1];
$t246 = $l9 + 8; if ($t246 + 4 > $__hbN) __oob($t246);
$l6 = unpack('V', $__hbM, $t246)[1];
$t247 = $l6 + 16; if ($t247 + 4 > $__hbN) __oob($t247);
$l1 = unpack('V', $__hbM, $t247)[1];
$t248 = ($l1 < 16);
if ($t248) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l6; if ($t249 + 4 > $__hbN) __oob($t249);
$t250 = ($l1 < (unpack('V', $__hbM, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l6 + 16; $t252 = $l1; if ($t251 + 4 > $__hbN) __oob($t251);
$__hbM[$t251] = chr($t252 & 255); $__hbM[$t251 + 1] = chr(($t252 >> 8) & 255); $__hbM[$t251 + 2] = chr(($t252 >> 16) & 255); $__hbM[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = f2853($l9, 4, 16);
$l1 = $t253;
$t254 = ($l1 === 0);
if ($t254) { break 2; }
} while (false);
$t255 = $l1 + 12; $t256 = $l7; if ($t255 + 4 > $__hbN) __oob($t255);
$__hbM[$t255] = chr($t256 & 255); $__hbM[$t255 + 1] = chr(($t256 >> 8) & 255); $__hbM[$t255 + 2] = chr(($t256 >> 16) & 255); $__hbM[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l1 + 8; $t258 = $l4; if ($t257 + 4 > $__hbN) __oob($t257);
$__hbM[$t257] = chr($t258 & 255); $__hbM[$t257 + 1] = chr(($t258 >> 8) & 255); $__hbM[$t257 + 2] = chr(($t258 >> 16) & 255); $__hbM[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l1 + 4; $t260 = ($l5 + $l8) & 0xFFFFFFFF; if ($t259 + 4 > $__hbN) __oob($t259);
$__hbM[$t259] = chr($t260 & 255); $__hbM[$t259 + 1] = chr(($t260 >> 8) & 255); $__hbM[$t259 + 2] = chr(($t260 >> 16) & 255); $__hbM[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l1; $t262 = ($l5 + $l2) & 0xFFFFFFFF; if ($t261 + 4 > $__hbN) __oob($t261);
$__hbM[$t261] = chr($t262 & 255); $__hbM[$t261 + 1] = chr(($t262 >> 8) & 255); $__hbM[$t261 + 2] = chr(($t262 >> 16) & 255); $__hbM[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l0 + 4; $t264 = $l1; if ($t263 + 4 > $__hbN) __oob($t263);
$__hbM[$t263] = chr($t264 & 255); $__hbM[$t263 + 1] = chr(($t264 >> 8) & 255); $__hbM[$t263 + 2] = chr(($t264 >> 16) & 255); $__hbM[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l0; $t266 = 11; if ($t265 + 1 > $__hbN) __oob($t265);
$__hbM[$t265] = chr($t266 & 255);
break 4;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t267 = $l1 + 56; if ($t267 + 4 > $__hbN) __oob($t267);
$l4 = unpack('V', $__hbM, $t267)[1];
$t268 = $l1 + 24; if ($t268 + 4 > $__hbN) __oob($t268);
$l1 = unpack('V', $__hbM, $t268)[1];
$t269 = $l3 + 96; $t270 = 14; if ($t269 + 4 > $__hbN) __oob($t269);
$__hbM[$t269] = chr($t270 & 255); $__hbM[$t269 + 1] = chr(($t270 >> 8) & 255); $__hbM[$t269 + 2] = chr(($t270 >> 16) & 255); $__hbM[$t269 + 3] = chr(($t270 >> 24) & 255);
$t271 = $l3 + 92; $t272 = 1106860; if ($t271 + 4 > $__hbN) __oob($t271);
$__hbM[$t271] = chr($t272 & 255); $__hbM[$t271 + 1] = chr(($t272 >> 8) & 255); $__hbM[$t271 + 2] = chr(($t272 >> 16) & 255); $__hbM[$t271 + 3] = chr(($t272 >> 24) & 255);
f2689(($l3 + 56) & 0xFFFFFFFF, 1049693, ($l3 + 92) & 0xFFFFFFFF);
$t273 = f2632(($l3 + 56) & 0xFFFFFFFF);
$t274 = f2628($t273, ($l4 + $l2) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t275 = f2633($t274, 1107211, 54);
$l1 = $t275;
$t276 = $l0; $t277 = 254; if ($t276 + 1 > $__hbN) __oob($t276);
$__hbM[$t276] = chr($t277 & 255);
$t278 = $l0 + 4; $t279 = $l1; if ($t278 + 4 > $__hbN) __oob($t278);
$__hbM[$t278] = chr($t279 & 255); $__hbM[$t278 + 1] = chr(($t279 >> 8) & 255); $__hbM[$t278 + 2] = chr(($t279 >> 16) & 255); $__hbM[$t278 + 3] = chr(($t279 >> 24) & 255);
break 2;
} while (false);
$t280 = $l0; $t281 = 255; if ($t280 + 1 > $__hbN) __oob($t280);
$__hbM[$t280] = chr($t281 & 255);
} while (false);
$__hbG0 = ($l3 + 112) & 0xFFFFFFFF;
}

function f2704($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l6 = 0;
do {
do {
do {
while (true) {
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = $l2 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = (((($l5 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t5) { break 2; }
$l5 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t6 = ($l5 > 9);
if ($t6) { break 2; }
f3028($l2, $l6, 0, 10, 0);
$t7 = $l2 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = ((unpack('P', $__hbM, $t7)[1]) !== 0);
if ($t8) { break 3; }
$t9 = $l2; if ($t9 + 8 > $__hbN) __oob($t9);
$l7 = unpack('P', $__hbM, $t9)[1];
$l6 = __add64($l7, $l5);
$t10 = __ltu64($l6, $l7);
if ($t10) { break 3; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== $l3);
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) !== $l4);
if ($t14) { break 1; }
$t15 = $l0; $t16 = 0; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
break 3;
} while (false);
$t17 = $l0 + 8; $t18 = $l6; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l0; $t20 = 1; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
break 2;
} while (false);
$t21 = $l1 + 56; if ($t21 + 4 > $__hbN) __oob($t21);
$l5 = unpack('V', $__hbM, $t21)[1];
$t22 = $l1 + 24; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = f2732(($l5 + $l4) & 0xFFFFFFFF, ($l5 + (unpack('V', $__hbM, $t22)[1])) & 0xFFFFFFFF, 1106610, 7);
$l1 = $t23;
$t24 = $l0; $t25 = 2; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0 + 8; $t27 = $l1; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2705($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = f2674($l1, 60);
$t2 = $t1;
if ($t2) { break 1; }
$l1 = 0;
$t3 = $l0 + 4; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
break 2;
} while (false);
$t5 = $l1 + 24; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
f2686(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t6 = $l2 + 48; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l2 + 52; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f2713(unpack('V', $__hbM, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
f2687($l1);
break 2;
} while (false);
do {
$t11 = f2674($l1, 92);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = $l1 + 48; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ord($__hbM[$t14]);
if ($t15) { break 3; }
f2686(($l2 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 40; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) !== 1);
if ($t17) { break 3; }
$t18 = $l2 + 44; if ($t18 + 4 > $__hbN) __oob($t18);
$l6 = unpack('V', $__hbM, $t18)[1];
$t19 = f2714($l6);
$t20 = ($t19 === 0);
if ($t20) { break 3; }
f2715(($l2 + 32) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 32; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) !== 1);
if ($t22) { break 3; }
$t23 = $l2 + 36; if ($t23 + 4 > $__hbN) __oob($t23);
$l7 = unpack('V', $__hbM, $t23)[1];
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
$t29 = $l1 + 56; if ($t29 + 4 > $__hbN) __oob($t29);
$l6 = unpack('V', $__hbM, $t29)[1];
$t30 = $l1 + 24; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = f2717(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t30)[1])) & 0xFFFFFFFF);
$l6 = $t31;
break 6;
} while (false);
f2718(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t32 = $l2 + 60; if ($t32 + 4 > $__hbN) __oob($t32);
$l6 = unpack('V', $__hbM, $t32)[1];
do {
$t33 = $l2 + 56; if ($t33 + 4 > $__hbN) __oob($t33);
$l7 = unpack('V', $__hbM, $t33)[1];
$t34 = $l7;
if ($t34 === 0) { break 5; } elseif ($t34 === 1) { break 1; } elseif ($t34 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t35 = f2713($l6);
$t36 = $t35;
if ($t36) { break 1; }
$t37 = $l1 + 56; if ($t37 + 4 > $__hbN) __oob($t37);
$l6 = unpack('V', $__hbM, $t37)[1];
$t38 = $l1 + 24; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = f2719(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t38)[1])) & 0xFFFFFFFF);
$l6 = $t39;
break 6;
} while (false);
$t40 = ($l7 === 2);
if ($t40) { break 5; }
} while (false);
while (true) {
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t41 = $l2 + 24; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = ((unpack('V', $__hbM, $t41)[1]) !== 1);
if ($t42) { break 1; }
$t43 = $l2 + 28; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = f2720(unpack('V', $__hbM, $t43)[1]);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
f2687($l1);
continue 2;
} while (false);
$t46 = $l1 + 24; if ($t46 + 4 > $__hbN) __oob($t46);
$l7 = unpack('V', $__hbM, $t46)[1];
do {
$t47 = f2674($l1, 92);
$t48 = $t47;
if ($t48) { break 1; }
$t49 = $l1 + 24; if ($t49 + 4 > $__hbN) __oob($t49);
$l5 = unpack('V', $__hbM, $t49)[1];
do {
$t50 = $l1 + 48; if ($t50 + 1 > $__hbN) __oob($t50);
$t51 = ord($__hbM[$t50]);
if ($t51) { break 1; }
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 16; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = ((unpack('V', $__hbM, $t52)[1]) !== 1);
if ($t53) { break 1; }
$t54 = $l2 + 20; if ($t54 + 4 > $__hbN) __oob($t54);
$l6 = unpack('V', $__hbM, $t54)[1];
$t55 = f2714($l6);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
f2715(($l2 + 8) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 8; if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = ((unpack('V', $__hbM, $t57)[1]) !== 1);
if ($t58) { break 1; }
$t59 = $l2 + 12; if ($t59 + 4 > $__hbN) __oob($t59);
$l7 = unpack('V', $__hbM, $t59)[1];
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
$t65 = $l1 + 56; if ($t65 + 4 > $__hbN) __oob($t65);
$l6 = unpack('V', $__hbM, $t65)[1];
$t66 = $l1 + 24; if ($t66 + 4 > $__hbN) __oob($t66);
$t67 = f2717(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t66)[1])) & 0xFFFFFFFF);
$l6 = $t67;
break 7;
} while (false);
f2688($l2, $l1, $l4, $l5);
$t68 = $l2 + 4; if ($t68 + 4 > $__hbN) __oob($t68);
$l6 = unpack('V', $__hbM, $t68)[1];
$t69 = $l2; if ($t69 + 4 > $__hbN) __oob($t69);
$l7 = unpack('V', $__hbM, $t69)[1];
do {
$t70 = f2674($l1, 62);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = $l1 + 24; if ($t72 + 4 > $__hbN) __oob($t72);
$l5 = unpack('V', $__hbM, $t72)[1];
break 4;
} while (false);
$t73 = $l0 + 4; $t74 = $l7; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 8; $t76 = $l6; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$l1 = 0;
break 7;
} while (false);
f2718(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t77 = $l2 + 60; if ($t77 + 4 > $__hbN) __oob($t77);
$l6 = unpack('V', $__hbM, $t77)[1];
do {
$t78 = $l2 + 56; if ($t78 + 4 > $__hbN) __oob($t78);
$l5 = unpack('V', $__hbM, $t78)[1];
$t79 = $l5;
if ($t79 === 0) { break 4; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t80 = f2720($l6);
$t81 = $t80;
if ($t81) { break 1; }
$t82 = $l1 + 56; if ($t82 + 4 > $__hbN) __oob($t82);
$l6 = unpack('V', $__hbM, $t82)[1];
$t83 = $l1 + 24; if ($t83 + 4 > $__hbN) __oob($t83);
$t84 = f2719(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t83)[1])) & 0xFFFFFFFF);
$l6 = $t84;
break 6;
} while (false);
$t85 = ($l5 !== 2);
if ($t85) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = $l1 + 56; if ($t86 + 4 > $__hbN) __oob($t86);
$l1 = unpack('V', $__hbM, $t86)[1];
$t87 = f2698(($l1 + $l3) & 0xFFFFFFFF, ($l1 + $l5) & 0xFFFFFFFF, 1106524, 20);
$t88 = $l0 + 4; $t89 = $t87; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$l1 = 1;
break 4;
} while (false);
$t90 = $l1 + 56; if ($t90 + 4 > $__hbN) __oob($t90);
$l6 = unpack('V', $__hbM, $t90)[1];
$t91 = $l1 + 24; if ($t91 + 4 > $__hbN) __oob($t91);
$t92 = f2719(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t91)[1])) & 0xFFFFFFFF);
$l6 = $t92;
break 2;
} while (false);
$t93 = $l1 + 56; if ($t93 + 4 > $__hbN) __oob($t93);
$l6 = unpack('V', $__hbM, $t93)[1];
$t94 = $l1 + 24; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = f2719(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t94)[1])) & 0xFFFFFFFF);
$l6 = $t95;
} while (false);
$t96 = $l0 + 4; $t97 = $l6; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$l1 = 1;
} while (false);
$t98 = $l0; $t99 = $l1; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f2706($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2655(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = ((unpack('V', $__hbM, $t3)[1]) + 1) & 0xFFFFFFFF;
$l5 = ($l5) ? $l5 : 4294967295;
f2536($l2, (($l5 > 4)) ? $l5 : 4, 4, 8);
$t4 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l5 + 4; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 28; $t11 = 1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 24; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 20; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 24; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l2 + 56; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 16; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 48; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l1 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l2 + 40; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l1; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l2 + 32; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
f2654(($l2 + 20) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t28 = $l2 + 28; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l0 + 8; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 20; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l0; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
break 2;
} while (false);
$t34 = $l0 + 8; $t35 = 0; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 17179869184; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f2707($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = f2674($l1, 91);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 25; $t4 = 2; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
break 2;
} while (false);
$t5 = f2674($l1, 94);
$l4 = $t5;
f2724(($l2 + 12) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
do {
$t7 = $l2 + 12; if ($t7 + 1 > $__hbN) __oob($t7);
$l6 = ord($__hbM[$t7]);
$t8 = ($l6 === 255);
if ($t8) { break 1; }
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l7 = unpack('V', $__hbM, $t9)[1];
$t10 = $l2 + 40; $t11 = $l7; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; if ($t12 + 8 > $__hbN) __oob($t12);
$l8 = unpack('P', $__hbM, $t12)[1];
$t13 = $l2 + 32; $t14 = $l8; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l2 + 12; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 16; $t18 = $l8; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 24; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
$t21 = f2674($l1, 93);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = $l1 + 56; if ($t23 + 4 > $__hbN) __oob($t23);
$l5 = unpack('V', $__hbM, $t23)[1];
$t24 = $l1 + 24; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = f2698(($l5 + $l3) & 0xFFFFFFFF, ($l5 + (unpack('V', $__hbM, $t24)[1])) & 0xFFFFFFFF, 1106586, 15);
$l1 = $t25;
$t26 = $l0 + 25; $t27 = 255; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l0; $t29 = $l1; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
break 3;
} while (false);
$t30 = $l1 + 56; if ($t30 + 4 > $__hbN) __oob($t30);
$l7 = unpack('V', $__hbM, $t30)[1];
$t31 = $l1 + 24; if ($t31 + 4 > $__hbN) __oob($t31);
$l1 = ($l7 + (unpack('V', $__hbM, $t31)[1])) & 0xFFFFFFFF;
$l3 = ($l7 + $l3) & 0xFFFFFFFF;
do {
$t32 = f2730($l6, ($l2 + 12) & 0xFFFFFFFF);
$l7 = $t32;
$t33 = $l4 & $l7;
if ($t33) { break 1; }
$t34 = $l2 + 40; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l0 + 20; $t36 = unpack('V', $__hbM, $t34)[1]; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0 + 12; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l0 + 26; $t41 = $l6; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = $l0 + 25; $t43 = $l7; if ($t42 + 1 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255);
$t44 = $l0 + 24; $t45 = $l4; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l0 + 8; $t47 = $l5; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = $l3; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
$t52 = $l2 + 60; $t53 = 14; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 56; $t55 = 1106860; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
f2689(($l2 + 44) & 0xFFFFFFFF, 1049636, ($l2 + 56) & 0xFFFFFFFF);
$t56 = f2632(($l2 + 44) & 0xFFFFFFFF);
$t57 = f2628($t56, $l3, $l1);
$t58 = f2633($t57, 1107407, 76);
$l1 = $t58;
$t59 = $l0 + 25; $t60 = 255; if ($t59 + 1 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255);
$t61 = $l0; $t62 = $l1; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
$t63 = $l0 + 25; $t64 = 255; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$t65 = $l0; $t66 = $l5; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f2708($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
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
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
do {
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = unpack('V', $__hbM, $t7)[1];
if ($t8) { break 1; }
do {
$t9 = ($l5 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
break 3;
} while (false);
$t11 = $l1 + 24; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 20; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l5 = 0;
break 3;
} while (false);
$l1 = 1;
$l6 = 4;
break 3;
} while (false);
f2697(($l2 + 8) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l3 = unpack('V', $__hbM, $t15)[1];
do {
$t16 = $l2 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l8 = unpack('V', $__hbM, $t16)[1];
$t17 = $l8;
if ($t17) { break 1; }
$l1 = 1;
$l6 = 4;
$l5 = $l3;
break 3;
} while (false);
$t18 = $l2 + 20; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2 + 28; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l2 + 40; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 12; if ($t24 + 4 > $__hbN) __oob($t24);
$l9 = unpack('V', $__hbM, $t24)[1];
$t25 = f2674($l1, 41);
$l10 = $t25;
$t26 = $l1 + 56; if ($t26 + 4 > $__hbN) __oob($t26);
$l11 = unpack('V', $__hbM, $t26)[1];
$t27 = $l1 + 24; if ($t27 + 4 > $__hbN) __oob($t27);
$l12 = ($l11 + (unpack('V', $__hbM, $t27)[1])) & 0xFFFFFFFF;
$l4 = ($l11 + $l4) & 0xFFFFFFFF;
do {
$t28 = $l10;
if ($t28) { break 1; }
$l1 = 1;
$l6 = 4;
$t29 = f2698($l4, $l12, 1106571, 15);
$l5 = $t29;
break 3;
} while (false);
$t30 = $l2 + 40; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l0 + 40; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 32; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l0 + 32; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l0 + 24; $t37 = $l9; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 20; $t39 = $l3; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 16; $t41 = $l7; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 12; $t43 = $l5; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 8; $t45 = $l12; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 4; $t47 = $l4; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = 0;
$l5 = $l8;
break 2;
} while (false);
$l1 = 0;
} while (false);
$t48 = $l0; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = (($l0 + $l6) & 0xFFFFFFFF); $t51 = $l5; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2709($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = f2694($l1, 40, 63);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t3 = $l2 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 58);
if ($t6) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t7 = $l1 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$l4 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
while (true) {
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t8 = $l2 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 20; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = ((((int)(($l7 === 58))) | ((int)(($l7 === 45)))) === 0);
if ($t11) { break 1; }
$t12 = f2674($l1, 45);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
$l7 = 0;
while (true) {
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t14 = $l2 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) !== 1);
if ($t15) { break 1; }
$t16 = $l2 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) !== 58);
if ($t17) { break 1; }
$t18 = $l6 & 1;
if ($t18) { break 6; }
break 7;
} while (false);
do {
do {
do {
$t19 = f2674($l1, 105);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = f2674($l1, 109);
$t22 = $t21;
if ($t22) { break 2; }
do {
$t23 = f2674($l1, 115);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = $l1 + 56; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l1 + 24; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = f2722(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__hbM, $t26)[1])) & 0xFFFFFFFF);
$l1 = $t27;
break 11;
} while (false);
$l8 = 4;
$l9 = ($l7 & 4) >> (2 & 31);
break 3;
} while (false);
$l8 = 1;
$l9 = $l7;
break 2;
} while (false);
$l8 = 2;
$l9 = ($l7 & 2) >> (1 & 31);
} while (false);
$l7 = $l8 | $l7;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t28 = f2674($l1, 105);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = f2674($l1, 109);
$t31 = $t30;
if ($t31) { break 2; }
do {
$t32 = f2674($l1, 115);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = $l1 + 56; if ($t34 + 4 > $__hbN) __oob($t34);
$l4 = unpack('V', $__hbM, $t34)[1];
$t35 = $l1 + 24; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = f2722(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__hbM, $t35)[1])) & 0xFFFFFFFF);
$l1 = $t36;
break 9;
} while (false);
$l7 = 4;
$l9 = ($l4 & 4) >> (2 & 31);
break 3;
} while (false);
$l7 = 1;
$l9 = $l4;
break 2;
} while (false);
$l7 = 2;
$l9 = ($l4 & 2) >> (1 & 31);
} while (false);
$l4 = $l7 | $l4;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$t37 = (($l6 & 1) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l1 + 56; if ($t38 + 4 > $__hbN) __oob($t38);
$l4 = unpack('V', $__hbM, $t38)[1];
$t39 = $l1 + 24; if ($t39 + 4 > $__hbN) __oob($t39);
$l1 = unpack('V', $__hbM, $t39)[1];
$t40 = $l2 + 76; $t41 = 14; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 72; $t43 = 1106860; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1061503, ($l2 + 72) & 0xFFFFFFFF);
$t44 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t45 = f2628($t44, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t46 = f2633($t45, 1107144, 34);
$l1 = $t46;
break 2;
} while (false);
do {
$t47 = ((($l4 | $l7) & 255) === 0);
if ($t47) { break 1; }
$l6 = 4294967293;
while (true) {
$t48 = ($l6 === 0);
if ($t48) { break 4; }
$l9 = ($l6 + 1106499) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t49 = $l9; if ($t49 + 1 > $__hbN) __oob($t49);
$l9 = ord($__hbM[$t49]);
$t50 = (($l9 & $l4) !== $l9);
if ($t50) { continue 1; }
$t51 = (($l9 & $l7) !== $l9);
if ($t51) { continue 1; }
break;
}
$t52 = $l1 + 56; if ($t52 + 4 > $__hbN) __oob($t52);
$l4 = unpack('V', $__hbM, $t52)[1];
$t53 = $l1 + 24; if ($t53 + 4 > $__hbN) __oob($t53);
$l1 = unpack('V', $__hbM, $t53)[1];
$t54 = $l2 + 76; $t55 = 14; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 72; $t57 = 1106860; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1049969, ($l2 + 72) & 0xFFFFFFFF);
$t58 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t59 = f2628($t58, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t60 = f2633($t59, 1107027, 46);
$l1 = $t60;
break 2;
} while (false);
$t61 = $l1 + 56; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
$t62 = $l1 + 24; if ($t62 + 4 > $__hbN) __oob($t62);
$l1 = unpack('V', $__hbM, $t62)[1];
$t63 = $l2 + 76; $t64 = 14; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 72; $t66 = 1106860; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1049929, ($l2 + 72) & 0xFFFFFFFF);
$t67 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t68 = f2628($t67, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t69 = f2633($t68, 1106870, 55);
$l1 = $t69;
} while (false);
$t70 = $l0 + 8; $t71 = 4294967295; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = $l1; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
break 5;
} while (false);
$t74 = $l1 + 56; if ($t74 + 4 > $__hbN) __oob($t74);
$t75 = ($l4 & 255) << (32 & 63);
$l4 = unpack('V', $__hbM, $t74)[1];
$t76 = $l1 + 24; if ($t76 + 4 > $__hbN) __oob($t76);
$l11 = ($t75 | ((($l4 + (unpack('V', $__hbM, $t76)[1])) & 0xFFFFFFFF))) | (($l7 & 255) << (40 & 63));
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l4 = 1;
} while (false);
$t77 = f2674($l1, 58);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
f2697(($l2 + 32) & 0xFFFFFFFF, $l1);
$t79 = $l2 + 32; if ($t79 + 4 > $__hbN) __oob($t79);
$l7 = unpack('V', $__hbM, $t79)[1];
$t80 = $l2 + 40; if ($t80 + 4 > $__hbN) __oob($t80);
$l9 = unpack('V', $__hbM, $t80)[1];
$t81 = $l9;
if ($t81) { break 2; }
$t82 = $l0 + 8; $t83 = 4294967295; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = $l7; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
break 3;
} while (false);
$t86 = $l0 + 8; $t87 = 2; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
break 2;
} while (false);
$t88 = $l2 + 44; if ($t88 + 8 > $__hbN) __oob($t88);
$t89 = $l2 + 56; $t90 = unpack('P', $__hbM, $t88)[1]; if ($t89 + 8 > $__hbN) __oob($t89);
__st64($__hbM, $t89, $t90);
$t91 = $l2 + 52; if ($t91 + 4 > $__hbN) __oob($t91);
$t92 = $l2 + 64; $t93 = unpack('V', $__hbM, $t91)[1]; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 36; if ($t94 + 4 > $__hbN) __oob($t94);
$l10 = unpack('V', $__hbM, $t94)[1];
$t95 = f2674($l1, 41);
$l8 = $t95;
$t96 = $l1 + 56; if ($t96 + 4 > $__hbN) __oob($t96);
$l5 = unpack('V', $__hbM, $t96)[1];
$t97 = $l1 + 24; if ($t97 + 4 > $__hbN) __oob($t97);
$l1 = ($l5 + (unpack('V', $__hbM, $t97)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
do {
$t98 = $l8;
if ($t98) { break 1; }
$t99 = f2698($l3, $l1, 1106547, 12);
$l1 = $t99;
$t100 = $l0 + 8; $t101 = 4294967295; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l1; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
break 2;
} while (false);
$t104 = $l2 + 64; if ($t104 + 4 > $__hbN) __oob($t104);
$t105 = $l0 + 44; $t106 = unpack('V', $__hbM, $t104)[1]; if ($t105 + 4 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255); $__hbM[$t105 + 1] = chr(($t106 >> 8) & 255); $__hbM[$t105 + 2] = chr(($t106 >> 16) & 255); $__hbM[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 56; if ($t107 + 8 > $__hbN) __oob($t107);
$t108 = $l0 + 36; $t109 = unpack('P', $__hbM, $t107)[1]; if ($t108 + 8 > $__hbN) __oob($t108);
__st64($__hbM, $t108, $t109);
$t110 = $l0 + 32; $t111 = $l9; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 28; $t113 = $l10; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 24; $t115 = $l7; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 16; $t117 = $l11; if ($t116 + 8 > $__hbN) __oob($t116);
__st64($__hbM, $t116, $t117);
$t118 = $l0 + 12; $t119 = $l6; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 8; $t121 = $l4; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 4; $t123 = $l1; if ($t122 + 4 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255); $__hbM[$t122 + 1] = chr(($t123 >> 8) & 255); $__hbM[$t122 + 2] = chr(($t123 >> 16) & 255); $__hbM[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = $l3; if ($t124 + 4 > $__hbN) __oob($t124);
$__hbM[$t124] = chr($t125 & 255); $__hbM[$t124 + 1] = chr(($t125 >> 8) & 255); $__hbM[$t124 + 2] = chr(($t125 >> 16) & 255); $__hbM[$t124 + 3] = chr(($t125 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

