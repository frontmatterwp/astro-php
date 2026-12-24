<?php
namespace AstroPHP\Internal\Generated;
function f1602($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l7 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
$t0 = f1555($l1, $l4);
$t1 = $t0;
if ($t1) { break 1; }
f1483(($l7 + 8) & 0xFFFFFFFF, 4294967295, $l6);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l7 + 136; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l7 + 128; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f1560(($l7 + 128) & 0xFFFFFFFF, $l4);
$t8 = $l7 + 136; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l7 + 120; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 128; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l7 + 112; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
f1600(($l7 + 128) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l2, $l6);
f1513(($l7 + 128) & 0xFFFFFFFF, $l4);
$t14 = $l7 + 136; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l7 + 32; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 128; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l7 + 24; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
f1473(($l7 + 112) & 0xFFFFFFFF);
$t20 = $l7 + 128; $t21 = 4294967294; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l7 + 132; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
f1492(($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, ($l6 << (5 & 31)) & 0xFFFFFFFF);
f1560(($l7 + 112) & 0xFFFFFFFF, $l5);
$t24 = $l7 + 120; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l7 + 48; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l7 + 112; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l7 + 40; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
break 2;
} while (false);
f1515(($l7 + 112) & 0xFFFFFFFF, $l4);
$t30 = $l1 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l7 + 136; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l7 + 128; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
f1595(($l7 + 52) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, $l2, ($l7 + 112) & 0xFFFFFFFF, $l6);
$t36 = $l7 + 52; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l7 + 8; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l7 + 60; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l7 + 16; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 64; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l7 + 24; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l7 + 72; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l7 + 32; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
f1509(($l7 + 40) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, $l5);
} while (false);
f1600(($l7 + 76) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l3, $l6);
do {
do {
$t48 = f1555(($l7 + 76) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l7 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l7 + 96; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 8; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l7 + 88; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l7 + 84; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l7 + 120; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l7 + 76; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l7 + 112; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l7 + 48; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l7 + 136; $t64 = unpack('V', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l7 + 40; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l7 + 128; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
f1556(($l7 + 100) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
$t68 = $l7 + 96; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l0 + 8; $t70 = unpack('V', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l7 + 88; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l0; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l7 + 100; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l7 + 108; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l0 + 20; $t79 = unpack('V', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
f1473(($l7 + 24) & 0xFFFFFFFF);
f1473($l5);
break 2;
} while (false);
$t80 = $l5 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l7 + 136; $t82 = unpack('V', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l5; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l7 + 128; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
f1600(($l7 + 112) & 0xFFFFFFFF, $l4, ($l7 + 128) & 0xFFFFFFFF, $l6);
f1603(($l7 + 8) & 0xFFFFFFFF, 1);
f1513(($l7 + 76) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF);
do {
$t86 = f1555(($l7 + 76) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
f1603(($l7 + 8) & 0xFFFFFFFF, 1);
f1513(($l7 + 76) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF);
} while (false);
f1473(($l7 + 112) & 0xFFFFFFFF);
$t88 = $l7 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l7 + 96; $t90 = unpack('V', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l7 + 8; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l7 + 88; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l7 + 84; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l7 + 120; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l7 + 76; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l7 + 112; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l7 + 48; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l7 + 136; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l7 + 40; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l7 + 128; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
f1556(($l7 + 100) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
$t106 = $l7 + 96; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l0 + 8; $t108 = unpack('V', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l7 + 88; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l0; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l7 + 100; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l0 + 12; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l7 + 108; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l0 + 20; $t117 = unpack('V', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
f1473(($l7 + 24) & 0xFFFFFFFF);
} while (false);
f1473($l4);
$__astroPHP_G0 = ($l7 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1603($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1541($l2, $l0);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 12; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f1564($l4, $l3, ($l2 + 12) & 0xFFFFFFFF, 1);
f1529($l0);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1604($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
f1515($l0, $l1);
$t1 = $l0 + 12; $t2 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1605($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
do {
do {
$t8 = ($l4 >= $l5);
if ($t8) { break 1; }
f1515(($l3 + 4) & 0xFFFFFFFF, $l2);
f1513(($l3 + 4) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
break 2;
} while (false);
f1515(($l3 + 4) & 0xFFFFFFFF, $l1);
f1513(($l3 + 4) & 0xFFFFFFFF, $l2);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1606($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f1515(($l3 + 4) & 0xFFFFFFFF, $l1);
f1560(($l3 + 4) & 0xFFFFFFFF, $l2);
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 4; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1607($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 === 0);
if ($t2) { break 1; }
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l2 === $l4);
if ($t6) { break 1; }
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
__copy($__astroPHP_M, ($l5 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
$t10 = $l3 + 8; $t11 = ($l1 + $l4) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1608($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 2; }
} while (false);
f1523($l0, $l1);
break 2;
} while (false);
f1541($l2, $l0);
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 12; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f1582($l4, $l3, ($l2 + 12) & 0xFFFFFFFF, 1);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
f1523($l0, 1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1609($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 & 33554432;
if ($t2) { break 1; }
do {
$t3 = $l2 & 67108864;
if ($t3) { break 1; }
$t4 = f2983($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f3016($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = f2993($l0, $l1);
return $t6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1610($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
f1544(($l2 + 4) & 0xFFFFFFFF, $l0, 10);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f2973($l1, (int)(($l3 !== 0)), 1, 0, unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$l0 = $t3;
f1546(($l2 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1611($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
$t0 = ((($l3 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
f1476($l4, $l1, $l2, 43);
do {
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = f1474($l5, $l6, 43);
$l7 = $t4;
$l1 = ($l7) ? $l1 : $l5;
$l2 = ($l7) ? $l2 : $l6;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
do {
$t6 = f1474($l1, $l2, 95);
$t7 = $t6;
if ($t7) { break 1; }
f1531(($l4 + 8) & 0xFFFFFFFF, $l2);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$l5 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l5 & 255) < 10);
if ($t10) { break 5; }
$t11 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t11) { break 4; }
$t12 = (((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t12) { break 2; }
$t13 = (($l6 & 255) !== 95);
if ($t13) { break 6; }
break 8;
} while (false);
do {
$t14 = ((__popcnt($l3)) === 1);
if ($t14) { break 1; }
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
f1548(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1], unpack('V', $__astroPHP_M, $t16)[1], $l3);
break 13;
} while (false);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l4 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f1533(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
$l2 = __clz32($l3);
$t19 = ($l2 === 31);
if ($t19) { break 2; }
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
do {
$l2 = $l2 ^ 31;
$t22 = __remu(32, $l2);
if ($t22) { break 1; }
f1547(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 13;
} while (false);
f1549(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 12;
} while (false);
$l5 = ($l6 + 4294967241) & 0xFFFFFFFF;
break 3;
} while (false);
f2996(1096516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l6 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t23 = (($l5 & 255) < ($l3 & 255));
if ($t23) { break 2; }
} while (false);
$t24 = $l0; $t25 = 4294967294; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
f1546(($l4 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
f133(($l4 + 8) & 0xFFFFFFFF, $l5);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = 1; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
break 4;
} while (false);
f2957(1091812, 63, 1096500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0; $t33 = 4294967294; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = 0; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
break 2;
} while (false);
$t36 = $l4 + 28; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l0 + 8; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 20; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l0; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
f1546(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1612($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 < 2);
if ($t2) { break 2; }
$l4 = $l1 >> (1 & 31);
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t3 = (($l0 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = (($l3 < (unpack('V', $__astroPHP_M, $t3)[1]))) ? $l2 : $l5;
$l1 = ($l1 - $l4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
return ($l2 + ((int)(($l3 >= (unpack('V', $__astroPHP_M, $t4)[1]))))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1613($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
f1614($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
f1615($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t4 = $l1 + 56; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 255);
if ($t5) { break 1; }
f1617($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t6 = $l1 + 64; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l2 === 0);
if ($t7) { break 1; }
f1618($l0, $l2);
} while (false);
f1619($l0, ($l1 + 68) & 0xFFFFFFFF);
$t8 = $l1 + 84; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f1620($l0, unpack('V', $__astroPHP_M, $t8)[1]);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1614($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 20);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1646($l0, $l1);
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1615($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1616($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = __mul32((unpack('V', $__astroPHP_M, $t8)[1]), 60);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1737($l0, $l3);
$l2 = ($l2 + 4294967236) & 0xFFFFFFFF;
$l3 = ($l3 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l2 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1617($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 13; } elseif ($t1 === 12) { break 14; } elseif ($t1 === 13) { break 15; } elseif ($t1 === 14) { break 16; } elseif ($t1 === 15) { break 17; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 19; } elseif ($t1 === 18) { break 20; } elseif ($t1 === 19) { break 21; } elseif ($t1 === 20) { break 22; } elseif ($t1 === 21) { break 23; } elseif ($t1 === 22) { break 24; } elseif ($t1 === 23) { break 25; } elseif ($t1 === 24) { break 26; } elseif ($t1 === 25) { break 27; } elseif ($t1 === 26) { break 28; } elseif ($t1 === 27) { break 29; } elseif ($t1 === 28) { break 30; } elseif ($t1 === 29) { break 31; } elseif ($t1 === 30) { break 32; } elseif ($t1 === 31) { break 33; } elseif ($t1 === 32) { break 34; } elseif ($t1 === 33) { break 35; } elseif ($t1 === 34) { break 36; } elseif ($t1 === 35) { break 37; } elseif ($t1 === 36) { break 38; } elseif ($t1 === 37) { break 39; } elseif ($t1 === 38) { break 40; } elseif ($t1 === 39) { break 41; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 42; } elseif ($t1 === 49) { break 42; } elseif ($t1 === 50) { break 42; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f1615($l0, unpack('V', $__astroPHP_M, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f1615($l0, unpack('V', $__astroPHP_M, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f1615($l0, unpack('V', $__astroPHP_M, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f1615($l0, unpack('V', $__astroPHP_M, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f1615($l0, unpack('V', $__astroPHP_M, $t6)[1]);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f1615($l0, unpack('V', $__astroPHP_M, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f1662($l0, unpack('V', $__astroPHP_M, $t8)[1]);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f1615($l0, unpack('V', $__astroPHP_M, $t9)[1]);
return;
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f1663($l0, unpack('V', $__astroPHP_M, $t10)[1]);
return;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f1615($l0, unpack('V', $__astroPHP_M, $t11)[1]);
return;
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f1664($l0, unpack('V', $__astroPHP_M, $t12)[1]);
return;
} while (false);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f1665($l0, unpack('V', $__astroPHP_M, $t13)[1]);
return;
} while (false);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
f1666($l0, unpack('V', $__astroPHP_M, $t14)[1]);
return;
} while (false);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f1646($l0, unpack('V', $__astroPHP_M, $t15)[1]);
return;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
f1667($l0, unpack('V', $__astroPHP_M, $t16)[1]);
return;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f1668($l0, unpack('V', $__astroPHP_M, $t17)[1]);
return;
} while (false);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f1669($l0, unpack('V', $__astroPHP_M, $t18)[1]);
return;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
f1670($l0, unpack('V', $__astroPHP_M, $t19)[1]);
return;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
f1671($l0, unpack('V', $__astroPHP_M, $t20)[1]);
return;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
f1672($l0, unpack('V', $__astroPHP_M, $t21)[1], $l1);
return;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
f1673($l0, unpack('V', $__astroPHP_M, $t22)[1]);
return;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
f1667($l0, unpack('V', $__astroPHP_M, $t23)[1]);
return;
} while (false);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
f1668($l0, unpack('V', $__astroPHP_M, $t24)[1]);
return;
} while (false);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
f1674($l0, unpack('V', $__astroPHP_M, $t25)[1]);
return;
} while (false);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
f1646($l0, unpack('V', $__astroPHP_M, $t26)[1]);
return;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
f1675($l0, unpack('V', $__astroPHP_M, $t27)[1]);
return;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
f1676($l0, unpack('V', $__astroPHP_M, $t28)[1]);
return;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
f1615($l0, unpack('V', $__astroPHP_M, $t29)[1]);
return;
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
f1646($l0, unpack('V', $__astroPHP_M, $t30)[1]);
return;
} while (false);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
f1677($l0, unpack('V', $__astroPHP_M, $t31)[1]);
return;
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
f1656($l0, unpack('V', $__astroPHP_M, $t32)[1]);
return;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
f1678($l0, unpack('V', $__astroPHP_M, $t33)[1]);
return;
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
f1643($l0, unpack('V', $__astroPHP_M, $t34)[1]);
return;
} while (false);
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
f1644($l0, unpack('V', $__astroPHP_M, $t35)[1]);
return;
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
f1679($l0, unpack('V', $__astroPHP_M, $t36)[1]);
return;
} while (false);
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
f1679($l0, unpack('V', $__astroPHP_M, $t37)[1]);
return;
} while (false);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
f1680($l0, unpack('V', $__astroPHP_M, $t38)[1]);
return;
} while (false);
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
f1646($l0, unpack('V', $__astroPHP_M, $t39)[1]);
return;
} while (false);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
f1681($l0, unpack('V', $__astroPHP_M, $t40)[1]);
return;
} while (false);
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
f1682($l0, unpack('V', $__astroPHP_M, $t41)[1]);
return;
} while (false);
f1683($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1618($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1740($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1619($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 24);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1636($l0, $l1);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1620($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = ((unpack('V', $__astroPHP_M, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
do {
do {
do {
do {
do {
$t12 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 3; } elseif ($t13 === 3) { break 4; } elseif ($t13 === 4) { break 5; } else { break 1; }
} while (false);
f1649($l0, $l4);
break 6;
} while (false);
f1723($l0, $l4);
break 5;
} while (false);
f1724($l0, $l4);
break 4;
} while (false);
f1724($l0, $l4);
break 3;
} while (false);
f1725($l0, $l4);
break 2;
} while (false);
do {
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l2 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l3; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1621($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 20; } elseif ($t2 === 1) { break 20; } elseif ($t2 === 2) { break 20; } elseif ($t2 === 3) { break 20; } elseif ($t2 === 4) { break 20; } elseif ($t2 === 5) { break 20; } elseif ($t2 === 6) { break 20; } elseif ($t2 === 7) { break 20; } elseif ($t2 === 8) { break 20; } elseif ($t2 === 9) { break 20; } elseif ($t2 === 10) { break 20; } elseif ($t2 === 11) { break 20; } elseif ($t2 === 12) { break 20; } elseif ($t2 === 13) { break 20; } elseif ($t2 === 14) { break 18; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 3; } elseif ($t2 === 17) { break 4; } elseif ($t2 === 18) { break 5; } elseif ($t2 === 19) { break 6; } elseif ($t2 === 20) { break 7; } elseif ($t2 === 21) { break 17; } elseif ($t2 === 22) { break 8; } elseif ($t2 === 23) { break 9; } elseif ($t2 === 24) { break 10; } elseif ($t2 === 25) { break 1; } elseif ($t2 === 26) { break 11; } elseif ($t2 === 27) { break 12; } elseif ($t2 === 28) { break 13; } elseif ($t2 === 29) { break 19; } elseif ($t2 === 30) { break 14; } elseif ($t2 === 31) { break 15; } elseif ($t2 === 32) { break 16; } elseif ($t2 === 33) { break 17; } elseif ($t2 === 34) { break 18; } elseif ($t2 === 35) { break 19; } elseif ($t2 === 36) { break 19; } elseif ($t2 === 37) { break 20; } else { break 20; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1622($l0, $l2);
return;
} while (false);
f1623($l0, $l2);
return;
} while (false);
f1624($l0, $l2);
return;
} while (false);
f1625($l0, $l2);
return;
} while (false);
f1626($l0, $l2);
return;
} while (false);
f1627($l0, $l2);
return;
} while (false);
f1628($l0, $l2);
return;
} while (false);
f1629($l0, $l2);
return;
} while (false);
f1630($l0, $l2);
return;
} while (false);
f1631($l0, $l2);
return;
} while (false);
f1632($l0, $l2);
return;
} while (false);
f1633($l0, $l2);
return;
} while (false);
f1634($l0, $l2);
return;
} while (false);
f1635($l0, $l2);
return;
} while (false);
f1636($l0, $l2);
return;
} while (false);
f1618($l0, $l2);
return;
} while (false);
f1637($l0, $l2);
return;
} while (false);
f1637($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1622($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 16) & 0xFFFFFFFF);
f1621($l0, ($l1 + 24) & 0xFFFFFFFF);
f1621($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1623($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f1640($l0, unpack('V', $__astroPHP_M, $t10)[1]);
$t11 = $l1 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f1637($l0, unpack('V', $__astroPHP_M, $t11)[1]);
do {
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l2 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1624($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
f1639($l0, $l2);
} while (false);
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f1640($l0, unpack('V', $__astroPHP_M, $t12)[1]);
$t13 = $l1 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f1637($l0, unpack('V', $__astroPHP_M, $t13)[1]);
do {
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l2 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1625($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 40; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1674($l0, $l2);
} while (false);
do {
$t10 = $l1 + 44; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 2);
if ($t11) { break 1; }
f1743($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 52; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
f1618($l0, $l2);
} while (false);
do {
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l2 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1626($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1627($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f1737($l0, unpack('V', $__astroPHP_M, $t8)[1]);
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l2 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1; $t16 = ((unpack('V', $__astroPHP_M, $t14)[1]) + $l2) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

