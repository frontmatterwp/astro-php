<?php
namespace AstroPHP\Internal\Generated;
function f2724($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2686(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = $l2 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 93);
if ($t3) { break 1; }
$t4 = $l1 + 49; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 2; }
$t6 = $l2 + 72; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 64; $t9 = 4; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 52; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 76; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
f2699(($l2 + 140) & 0xFFFFFFFF, $l1);
$t14 = $l2 + 144; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
do {
do {
do {
$t15 = $l2 + 140; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = ord($__astroPHP_M[$t15]);
$t16 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 1; } else { break 2; }
} while (false);
$t17 = $l0; $t18 = 0; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l2 + 64; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 143; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l2 + 140; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 1; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l2 + 72; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l2 + 151; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l2 + 148; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 9; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l2 + 155; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 16; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 8;
} while (false);
$t34 = $l1 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l6 = unpack('V', $__astroPHP_M, $t34)[1];
do {
$t35 = f2674($l1, 45);
$t36 = $t35;
if ($t36) { break 1; }
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
continue 5;
} while (false);
$t37 = $l1 + 24; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l7 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 56; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l8 = unpack('V', $__astroPHP_M, $t38)[1];
do {
do {
$t39 = $l1 + 52; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l9 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l9 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l10 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l10 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l11 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l11 < 16);
if ($t42) { break 1; }
$l11 = (($l11 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t43 = $l10; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l11 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = $l10 + 16; $t46 = $l11; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 2;
} while (false);
$t47 = f2853($l9, 4, 16);
$l11 = $t47;
$t48 = ($l11 === 0);
if ($t48) { break 3; }
} while (false);
$t49 = $l11 + 12; $t50 = 8; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l11 + 8; $t52 = 45; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l11 + 4; $t54 = ($l8 + $l7) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l11; $t56 = ($l8 + $l6) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
f2699(($l2 + 140) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 144; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l8 = unpack('V', $__astroPHP_M, $t57)[1];
do {
do {
$t58 = $l2 + 140; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l10 = ord($__astroPHP_M[$t58]);
$t59 = ($l10 + 4294967042) & 0xFFFFFFFF;
if ($t59 === 0) { break 1; } elseif ($t59 === 1) { break 5; } else { break 2; }
} while (false);
$l4 = $l8;
break 2;
} while (false);
do {
do {
do {
$t60 = ($l5 !== 3);
if ($t60) { break 1; }
$t61 = ($l10 === 3);
if ($t61) { break 2; }
} while (false);
$t62 = $l1 + 48; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ord($__astroPHP_M[$t62]);
if ($t63) { break 2; }
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
f2681(($l2 + 64) & 0xFFFFFFFF, 3, $l11);
f2681(($l2 + 64) & 0xFFFFFFFF, $l10, $l8);
continue 6;
} while (false);
do {
$t64 = $l8 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l11 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l4 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l11 < (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
$t67 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l4 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l8 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
f2787(($l2 + 48) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t67)[1], unpack('V', $__astroPHP_M, $t68)[1], unpack('V', $__astroPHP_M, $t69)[1], unpack('V', $__astroPHP_M, $t70)[1]);
$t71 = $l4; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l2 + 96; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l4 + 8; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l2 + 104; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l8; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l2 + 80; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l8 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 88; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l2 + 52; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l5 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l2 + 48; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l3 = unpack('V', $__astroPHP_M, $t84)[1];
do {
do {
$t85 = $l1 + 52; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l6 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l6 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l11 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l11 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l4 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l4 < 40);
if ($t88) { break 1; }
$l4 = (($l4 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t89 = $l11; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l4 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l11 + 16; $t92 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
break 2;
} while (false);
$t93 = f2853($l6, 4, 40);
$l4 = $t93;
$t94 = ($l4 === 0);
if ($t94) { break 5; }
} while (false);
$t95 = $l4 + 4; $t96 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l4; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l2 + 96; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l4 + 8; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l2 + 104; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
$t103 = $l4 + 16; $t104 = unpack('P', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$t105 = $l2 + 80; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$t106 = $l4 + 24; $t107 = unpack('P', $__astroPHP_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l2 + 88; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
$t109 = $l4 + 32; $t110 = unpack('P', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
f2681(($l2 + 64) & 0xFFFFFFFF, 0, $l4);
continue 6;
} while (false);
$t111 = $l1 + 56; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l4 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l1 + 24; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l1 = ($l4 + (unpack('V', $__astroPHP_M, $t112)[1])) & 0xFFFFFFFF;
$l4 = ($l4 + $l6) & 0xFFFFFFFF;
do {
$t113 = ($l11 !== 45);
if ($t113) { break 1; }
$t114 = $l2 + 120; $t115 = 14; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 116; $t117 = 1103404; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1058081, ($l2 + 116) & 0xFFFFFFFF);
$t118 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t119 = f2628($t118, $l4, $l1);
$t120 = f2633($t119, 1105197, 61);
$l4 = $t120;
break 3;
} while (false);
$t121 = f2725($l4, $l1, 1103202, 10);
$l4 = $t121;
break 2;
} while (false);
$t122 = $l1 + 56; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l4 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l1 + 24; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l1 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l2 + 120; $t125 = 14; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l2 + 116; $t127 = 1103404; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1058403, ($l2 + 116) & 0xFFFFFFFF);
$t128 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t129 = f2628($t128, ($l4 + $l3) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t130 = f2633($t129, 1104736, 102);
$l4 = $t130;
} while (false);
$t131 = $l0; $t132 = 255; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
$t133 = $l0 + 4; $t134 = $l4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
break 6;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
f2681(($l2 + 64) & 0xFFFFFFFF, 3, $l11);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l0 + 12; $t136 = 0; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0 + 4; $t138 = 4; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l0; $t140 = 0; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
$t141 = $l1 + 52; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = $l0 + 16; $t143 = unpack('V', $__astroPHP_M, $t141)[1]; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
break 2;
} while (false);
f2726(($l2 + 140) & 0xFFFFFFFF, $l1);
$t144 = $l2 + 144; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l4 = unpack('V', $__astroPHP_M, $t144)[1];
do {
do {
do {
$t145 = $l2 + 140; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$l11 = ord($__astroPHP_M[$t145]);
$t146 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t146 === 0) { break 1; } elseif ($t146 === 1) { break 3; } else { break 2; }
} while (false);
$t147 = $l0; $t148 = 255; if ($t147 < 0 || $t147 + 1 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255);
$t149 = $l0 + 4; $t150 = $l4; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
break 3;
} while (false);
f2727($l0, $l1, $l11, $l4);
break 2;
} while (false);
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t151 = $l2 + 144; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l4 = unpack('V', $__astroPHP_M, $t151)[1];
do {
do {
do {
do {
do {
do {
$t152 = $l2 + 140; if ($t152 < 0 || $t152 + 1 > $__astroPHP_N) __oob($t152);
$l11 = ord($__astroPHP_M[$t152]);
$t153 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t153 === 0) { break 1; } elseif ($t153 === 1) { break 3; } else { break 2; }
} while (false);
$t154 = $l0; $t155 = 255; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255);
$t156 = $l0 + 4; $t157 = $l4; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
break 6;
} while (false);
f2686(($l2 + 40) & 0xFFFFFFFF, $l1);
$t158 = $l2 + 44; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l5 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l2 + 40; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t159)[1]) !== 1));
$t160 = $l3;
if ($t160) { break 2; }
$t161 = ($l5 !== 38);
if ($t161) { break 2; }
f2715(($l2 + 16) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 16; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = ((unpack('V', $__astroPHP_M, $t162)[1]) !== 1);
if ($t163) { break 3; }
$t164 = $l2 + 20; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = ((unpack('V', $__astroPHP_M, $t164)[1]) !== 38);
if ($t165) { break 3; }
$t166 = $l2 + 168; $t167 = 0; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l2 + 160; $t169 = 4; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
$t170 = $l1 + 52; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = $l2 + 172; $t172 = unpack('V', $__astroPHP_M, $t170)[1]; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
f2681(($l2 + 160) & 0xFFFFFFFF, $l11, $l4);
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t173 = $l2 + 8; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = ((unpack('V', $__astroPHP_M, $t173)[1]) !== 1);
if ($t174) { break 1; }
$t175 = $l2 + 12; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = ((unpack('V', $__astroPHP_M, $t175)[1]) === 93);
if ($t176) { break 2; }
} while (false);
$t177 = f2694($l1, 38, 38);
$t178 = ($t177 === 0);
if ($t178) { break 5; }
$t179 = $l1 + 24; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l4 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = f2674($l1, 38);
$t181 = $t180;
if ($t181) { break 2; }
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t182 = $l2 + 144; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l4 = unpack('V', $__astroPHP_M, $t182)[1];
$t183 = $l2 + 140; if ($t183 < 0 || $t183 + 1 > $__astroPHP_N) __oob($t183);
$l11 = ord($__astroPHP_M[$t183]);
$t184 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t184 === 0) { break 6; } elseif ($t184 === 1) { break 5; } else { break 3; }
} while (false);
$t185 = $l0; $t186 = 1; if ($t185 < 0 || $t185 + 1 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255);
$t187 = $l2 + 160; if ($t187 < 0 || $t187 + 8 > $__astroPHP_N) __oob($t187);
$t188 = $l2 + 143; $t189 = unpack('P', $__astroPHP_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
__st64($__astroPHP_M, $t188, $t189);
$t190 = $l2 + 140; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
$t191 = $l0 + 1; $t192 = unpack('P', $__astroPHP_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
__st64($__astroPHP_M, $t191, $t192);
$t193 = $l2 + 168; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
$t194 = $l2 + 151; $t195 = unpack('P', $__astroPHP_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
__st64($__astroPHP_M, $t194, $t195);
$t196 = $l2 + 148; if ($t196 < 0 || $t196 + 8 > $__astroPHP_N) __oob($t196);
$t197 = $l0 + 9; $t198 = unpack('P', $__astroPHP_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
__st64($__astroPHP_M, $t197, $t198);
$t199 = $l2 + 155; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$t200 = $l0 + 16; $t201 = unpack('V', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
break 10;
} while (false);
$t202 = $l1 + 56; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$l11 = unpack('V', $__astroPHP_M, $t202)[1];
$t203 = $l1 + 24; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l1 = unpack('V', $__astroPHP_M, $t203)[1];
$t204 = $l2 + 100; $t205 = 14; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 96; $t207 = 1103404; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1058192, ($l2 + 96) & 0xFFFFFFFF);
$t208 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t209 = f2628($t208, ($l11 + $l4) & 0xFFFFFFFF, ($l11 + $l1) & 0xFFFFFFFF);
$t210 = f2633($t209, 1105060, 63);
$l4 = $t210;
break 4;
} while (false);
f2681(($l2 + 160) & 0xFFFFFFFF, $l11, $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t211 = $l1 + 56; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$t212 = $l1 + 24; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l1 = ((unpack('V', $__astroPHP_M, $t211)[1]) + (unpack('V', $__astroPHP_M, $t212)[1])) & 0xFFFFFFFF;
$t213 = f2729($l1, $l1, 1103212, 18);
$l4 = $t213;
} while (false);
$t214 = $l0; $t215 = 255; if ($t214 < 0 || $t214 + 1 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255);
$t216 = $l0 + 4; $t217 = $l4; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
break 5;
} while (false);
$t218 = $l1 + 56; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l4 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = $l1 + 24; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l1 = unpack('V', $__astroPHP_M, $t219)[1];
$t220 = $l2 + 100; $t221 = 14; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255); $__astroPHP_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroPHP_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroPHP_M[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l2 + 96; $t223 = 1103404; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1058339, ($l2 + 96) & 0xFFFFFFFF);
$t224 = f2632(($l2 + 140) & 0xFFFFFFFF);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
$t225 = f2628($t224, $l1, $l1);
$t226 = f2633($t225, 1104453, 56);
$l1 = $t226;
$t227 = $l0; $t228 = 255; if ($t227 < 0 || $t227 + 1 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255);
$t229 = $l0 + 4; $t230 = $l1; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
break 4;
} while (false);
$t231 = $l3;
if ($t231) { break 1; }
$t232 = ($l5 !== 45);
if ($t232) { break 1; }
f2715(($l2 + 32) & 0xFFFFFFFF, $l1);
$t233 = $l2 + 32; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$t234 = ((unpack('V', $__astroPHP_M, $t233)[1]) !== 1);
if ($t234) { break 1; }
$t235 = $l2 + 36; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$t236 = ((unpack('V', $__astroPHP_M, $t235)[1]) === 45);
if ($t236) { break 2; }
} while (false);
f2727($l0, $l1, $l11, $l4);
break 2;
} while (false);
$t237 = $l2 + 132; $t238 = 0; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l2 + 124; $t240 = 4; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
__st64($__astroPHP_M, $t239, $t240);
$t241 = $l1 + 52; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$t242 = $l2 + 136; $t243 = unpack('V', $__astroPHP_M, $t241)[1]; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255); $__astroPHP_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroPHP_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroPHP_M[$t242 + 3] = chr(($t243 >> 24) & 255);
f2681(($l2 + 124) & 0xFFFFFFFF, $l11, $l4);
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t244 = $l2 + 24; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$t245 = ((unpack('V', $__astroPHP_M, $t244)[1]) !== 1);
if ($t245) { break 1; }
$t246 = $l2 + 28; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = ((unpack('V', $__astroPHP_M, $t246)[1]) === 93);
if ($t247) { break 4; }
} while (false);
do {
$t248 = f2694($l1, 45, 45);
$t249 = ($t248 === 0);
if ($t249) { break 1; }
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t250 = $l2 + 144; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$l4 = unpack('V', $__astroPHP_M, $t250)[1];
do {
$t251 = $l2 + 140; if ($t251 < 0 || $t251 + 1 > $__astroPHP_N) __oob($t251);
$l11 = ord($__astroPHP_M[$t251]);
$t252 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t252 === 0) { break 4; } elseif ($t252 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l2 + 124) & 0xFFFFFFFF, $l11, $l4);
continue 2;
} while (false);
break;
}
$t253 = $l1 + 56; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$t254 = $l1 + 24; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$l1 = ((unpack('V', $__astroPHP_M, $t253)[1]) + (unpack('V', $__astroPHP_M, $t254)[1])) & 0xFFFFFFFF;
$t255 = f2729($l1, $l1, 1103185, 17);
$l4 = $t255;
} while (false);
$t256 = $l0; $t257 = 255; if ($t256 < 0 || $t256 + 1 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255);
$t258 = $l0 + 4; $t259 = $l4; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
break 2;
} while (false);
$t260 = $l0; $t261 = 2; if ($t260 < 0 || $t260 + 1 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255);
$t262 = $l2 + 124; if ($t262 < 0 || $t262 + 8 > $__astroPHP_N) __oob($t262);
$t263 = $l2 + 143; $t264 = unpack('P', $__astroPHP_M, $t262)[1]; if ($t263 < 0 || $t263 + 8 > $__astroPHP_N) __oob($t263);
__st64($__astroPHP_M, $t263, $t264);
$t265 = $l2 + 140; if ($t265 < 0 || $t265 + 8 > $__astroPHP_N) __oob($t265);
$t266 = $l0 + 1; $t267 = unpack('P', $__astroPHP_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroPHP_N) __oob($t266);
__st64($__astroPHP_M, $t266, $t267);
$t268 = $l2 + 132; if ($t268 < 0 || $t268 + 8 > $__astroPHP_N) __oob($t268);
$t269 = $l2 + 151; $t270 = unpack('P', $__astroPHP_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroPHP_N) __oob($t269);
__st64($__astroPHP_M, $t269, $t270);
$t271 = $l2 + 148; if ($t271 < 0 || $t271 + 8 > $__astroPHP_N) __oob($t271);
$t272 = $l0 + 9; $t273 = unpack('P', $__astroPHP_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroPHP_N) __oob($t272);
__st64($__astroPHP_M, $t272, $t273);
$t274 = $l2 + 155; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$t275 = $l0 + 16; $t276 = unpack('V', $__astroPHP_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2725($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1103404; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1058119, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1104838, 96);
$l3 = $t14;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2726($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
f2731(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = ($l5 !== 254);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0; $t6 = 254; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l2 + 21; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 28; $t11 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l2 + 23; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 30; $t14 = ord($__astroPHP_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
do {
$t15 = ($l5 === 255);
if ($t15) { break 1; }
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = f2674($l1, 45);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
f2731(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l9 = ord($__astroPHP_M[$t21]);
$t22 = ($l9 !== 254);
if ($t22) { break 1; }
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0; $t25 = 254; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 3;
} while (false);
$t28 = $l2 + 21; if ($t28 < 0 || $t28 + 2 > $__astroPHP_N) __oob($t28);
$t29 = $l2 + 24; $t30 = (ord($__astroPHP_M[$t28]) | (ord($__astroPHP_M[$t28 + 1]) << 8)); if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l2 + 23; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 26; $t33 = ord($__astroPHP_M[$t31]); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = ($l9 === 255);
if ($t34) { break 1; }
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l10 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l2 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
f2787($l2, $l8, $l7, $l10, $l11);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l12 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l13 = unpack('V', $__astroPHP_M, $t39)[1];
do {
do {
$t40 = ($l3 < $l6);
if ($t40) { break 1; }
do {
do {
$t41 = $l1 + 52; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l14 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l14 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l1 < 40);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t45 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l1 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l4 + 16; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = f2853($l14, 4, 40);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 3; }
} while (false);
$t51 = $l1 + 20; $t52 = $l5; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l1 + 16; $t54 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 12; $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 8; $t58 = $l8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 4; $t60 = $l12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; $t62 = $l13; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 28; if ($t63 < 0 || $t63 + 2 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 21; $t65 = (ord($__astroPHP_M[$t63]) | (ord($__astroPHP_M[$t63 + 1]) << 8)); if ($t64 < 0 || $t64 + 2 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255);
$t66 = $l2 + 30; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 23; $t68 = ord($__astroPHP_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l1 + 36; $t70 = $l9; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 32; $t72 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 28; $t74 = $l11; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 24; $t76 = $l10; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 24; if ($t77 < 0 || $t77 + 2 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 37; $t79 = (ord($__astroPHP_M[$t77]) | (ord($__astroPHP_M[$t77 + 1]) << 8)); if ($t78 < 0 || $t78 + 2 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255);
$t80 = $l2 + 26; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = $l1 + 39; $t82 = ord($__astroPHP_M[$t80]); if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = 0; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255);
break 4;
} while (false);
$t87 = f2725($l13, $l12, 1103145, 9);
$l1 = $t87;
$t88 = $l0; $t89 = 254; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$t90 = $l0 + 4; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t92 = $l1 + 24; $t93 = $l3; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 20; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 4; $t97 = 0; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = 255; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2727($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2726(($l4 + 12) & 0xFFFFFFFF, $l1);
$t7 = $l4 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l2 = ord($__astroPHP_M[$t8]);
$t9 = ($l2 + 4294967042) & 0xFFFFFFFF;
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
continue 2;
} while (false);
f2728(($l4 + 12) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l4 + 12; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ord($__astroPHP_M[$t11]);
$t12 = ($l2 + 4294967042) & 0xFFFFFFFF;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
continue 2;
} while (false);
break;
}
$t13 = $l0; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l4 + 15; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 1; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l4 + 40; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 23; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l4 + 20; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 9; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l4 + 27; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 16; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
$t30 = $l0; $t31 = 255; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 4; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

