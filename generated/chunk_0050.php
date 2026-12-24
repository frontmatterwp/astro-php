<?php
namespace AstroPHP\Internal\Generated;
function f1393($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 240) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f337($l1);
f752(($l4 + 56) & 0xFFFFFFFF, $l1);
f2604(($l4 + 48) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
$t0 = $l4 + 48; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f753(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
$l5 = $t2;
do {
do {
do {
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
$t4 = ($l6 === 130);
if ($t4) { break 1; }
$t5 = ($l6 !== 141);
if ($t5) { break 2; }
f337($l1);
do {
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 130);
if ($t7) { break 1; }
f337($l1);
} while (false);
$t8 = $l1 + 548; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5;
if ($t9) { break 3; }
f2786(($l4 + 40) & 0xFFFFFFFF, $l6);
$t10 = $l4 + 196; $t11 = 4294967295; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l4 + 188; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 180; $t15 = 4; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 172; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 164; $t19 = 4; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l4 + 152; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 136; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 128; $t25 = 4; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l4 + 120; $t27 = 1; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 540; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l4 + 204; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 544; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l4 + 192; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 176; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 140; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l4 + 112; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = f754($l5, $l2, $l6, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t41;
$t42 = $l4 + 228; $t43 = -4294967290; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l4 + 224; $t45 = 1065272; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 220; $t47 = ($l2 + 7) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4 + 216; $t49 = ($l2 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t50;
$t51 = $l1 + 544; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l4 + 64; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l4 + 80; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l4 + 56; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l4 + 72; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = f411($l7, $l2, $l6, 0, $l3, 0, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t58;
$t59 = $l1 + 544; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 5, $l5);
$t60 = f405($l1, $l2, $l6, $l3, ($l4 + 72) & 0xFFFFFFFF, 0);
$l1 = $t60;
break 4;
} while (false);
f337($l1);
} while (false);
$t61 = $l1 + 548; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l6 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 304; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 308; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
f746(($l4 + 32) & 0xFFFFFFFF, $l6, unpack('V', $__astroPHP_M, $t62)[1], unpack('V', $__astroPHP_M, $t63)[1]);
do {
do {
$t64 = $l4 + 32; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l7 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l7 === 0);
if ($t65) { break 1; }
$t66 = $l4 + 36; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
f396(($l4 + 24) & 0xFFFFFFFF, $l7, unpack('V', $__astroPHP_M, $t66)[1], 1065278, 8);
$t67 = $l4 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = (unpack('V', $__astroPHP_M, $t67)[1]) & 1;
if ($t68) { break 2; }
$t69 = $l1 + 548; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l6 = unpack('V', $__astroPHP_M, $t69)[1];
} while (false);
f2786(($l4 + 8) & 0xFFFFFFFF, $l6);
$t70 = $l4 + 196; $t71 = 4294967295; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l4 + 188; $t73 = 0; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l4 + 180; $t75 = 4; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l4 + 172; $t77 = 0; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 164; $t79 = 4; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l4 + 152; $t81 = 0; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 136; $t83 = 0; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 128; $t85 = 4; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l4 + 120; $t87 = 1; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l1 + 540; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l4 + 204; $t90 = unpack('V', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 544; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l5 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l4 + 192; $t93 = $l5; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l4 + 176; $t95 = $l5; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 140; $t97 = $l5; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 8; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l4 + 112; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = f754($l5, $l2, $l6, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t101;
$t102 = $l4 + 228; $t103 = -4294967290; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l4 + 224; $t105 = 1065272; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 220; $t107 = ($l2 + 7) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4 + 216; $t109 = ($l2 + 1) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t110;
$t111 = $l1 + 544; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l7 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l4 + 84; $t113 = $l7; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 80; $t115 = 0; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l4 + 72; $t117 = 4; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = f411($l7, $l2, $l6, 0, $l3, 0, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t118;
$t119 = $l1 + 544; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l1 = unpack('V', $__astroPHP_M, $t119)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 5, $l5);
$t120 = f405($l1, $l2, $l6, $l3, ($l4 + 72) & 0xFFFFFFFF, 0);
$l1 = $t120;
break 3;
} while (false);
$t121 = $l1 + 48; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l4 + 28; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l8 = ((unpack('V', $__astroPHP_M, $t122)[1]) + $l6) & 0xFFFFFFFF;
$t123 = $l1 + 56; $t124 = ((unpack('V', $__astroPHP_M, $t121)[1]) + $l8) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
f747(($l4 + 112) & 0xFFFFFFFF, $l1);
$t125 = $l4 + 112; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$l11 = unpack('P', $__astroPHP_M, $t125)[1];
$t126 = $l4 + 120; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l1 + 296; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l1 + 288; $t130 = $l11; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
f337($l1);
f337($l1);
f337($l1);
do {
do {
$t131 = $l1 + 296; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = (((((unpack('P', $__astroPHP_M, $t131)[1]) & 0xFFFFFFFF)) & 255) === 130);
if ($t132) { break 1; }
$t133 = $l1 + 288; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$l7 = ((__shru64((unpack('P', $__astroPHP_M, $t133)[1]), 32)) & 0xFFFFFFFF);
break 2;
} while (false);
f337($l1);
$t134 = $l1 + 548; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l7 = unpack('V', $__astroPHP_M, $t134)[1];
} while (false);
$t135 = $l1 + 48; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l1 + 56; $t137 = ((unpack('V', $__astroPHP_M, $t135)[1]) + $l7) & 0xFFFFFFFF; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
do {
do {
$t138 = $l3;
if ($t138) { break 1; }
f761(($l4 + 112) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
f747(($l4 + 112) & 0xFFFFFFFF, $l1);
} while (false);
$t139 = $l4 + 120; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l1 + 296; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l4 + 112; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l1 + 288; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
do {
$t145 = $l5;
if ($t145) { break 1; }
$t146 = $l4 + 196; $t147 = 4294967295; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l4 + 188; $t149 = 0; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l4 + 180; $t151 = 4; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$t152 = $l4 + 172; $t153 = 0; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l4 + 164; $t155 = 4; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
$t156 = $l4 + 152; $t157 = 0; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l4 + 136; $t159 = 0; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l4 + 128; $t161 = 4; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l4 + 120; $t163 = 1; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
$t164 = $l4 + 116; $t165 = $l8; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l4 + 112; $t167 = $l6; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l1 + 540; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$t169 = $l4 + 204; $t170 = unpack('V', $__astroPHP_M, $t168)[1]; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l1 + 544; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l5 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = $l4 + 192; $t173 = $l5; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l4 + 176; $t175 = $l5; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l4 + 140; $t177 = $l5; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = f754($l5, $l2, $l7, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t178;
$t179 = $l4 + 84; $t180 = -4294967290; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
__st64($__astroPHP_M, $t179, $t180);
$t181 = $l4 + 80; $t182 = 1065272; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l4 + 76; $t184 = ($l2 + 7) & 0xFFFFFFFF; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l4 + 72; $t186 = ($l2 + 1) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = f425($l1, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t187;
$t188 = $l1 + 544; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l9 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l4 + 64; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$t190 = $l4 + 224; $t191 = unpack('P', $__astroPHP_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
__st64($__astroPHP_M, $t190, $t191);
$t192 = $l4 + 56; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
$t193 = $l4 + 216; $t194 = unpack('P', $__astroPHP_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
__st64($__astroPHP_M, $t193, $t194);
$t195 = f411($l9, $l2, $l6, 0, $l3, 0, ($l4 + 216) & 0xFFFFFFFF);
$l6 = $t195;
$t196 = $l4 + 228; $t197 = -4294967290; if ($t196 < 0 || $t196 + 8 > $__astroPHP_N) __oob($t196);
__st64($__astroPHP_M, $t196, $t197);
$t198 = $l4 + 224; $t199 = 1065272; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l4 + 220; $t201 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l4 + 216; $t203 = ($l8 + 2) & 0xFFFFFFFF; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t204;
$t205 = $l1 + 544; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$t206 = f756(unpack('V', $__astroPHP_M, $t205)[1], $l8, $l7, 0, $l3);
$l3 = $t206;
$t207 = $l1 + 544; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l1 = unpack('V', $__astroPHP_M, $t207)[1];
f417(($l4 + 96) & 0xFFFFFFFF, $l1, 5, $l5);
$t208 = f405($l1, $l2, $l7, $l6, ($l4 + 96) & 0xFFFFFFFF, $l3);
$l1 = $t208;
break 3;
} while (false);
$t209 = $l4 + 228; $t210 = -4294967290; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
__st64($__astroPHP_M, $t209, $t210);
$t211 = $l4 + 224; $t212 = 1065272; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l4 + 220; $t214 = ($l2 + 7) & 0xFFFFFFFF; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255); $__astroPHP_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroPHP_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroPHP_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l4 + 216; $t216 = ($l2 + 1) & 0xFFFFFFFF; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t217;
$t218 = $l1 + 544; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l3 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = $l4 + 64; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
$t220 = $l4 + 120; $t221 = unpack('P', $__astroPHP_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
$t222 = $l4 + 56; if ($t222 < 0 || $t222 + 8 > $__astroPHP_N) __oob($t222);
$t223 = $l4 + 112; $t224 = unpack('P', $__astroPHP_M, $t222)[1]; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
__st64($__astroPHP_M, $t223, $t224);
$t225 = f411($l3, $l2, $l6, 0, $l5, 0, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t225;
$t226 = $l4 + 124; $t227 = -4294967290; if ($t226 < 0 || $t226 + 8 > $__astroPHP_N) __oob($t226);
__st64($__astroPHP_M, $t226, $t227);
$t228 = $l4 + 120; $t229 = 1065272; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l4 + 116; $t231 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l4 + 112; $t233 = ($l8 + 2) & 0xFFFFFFFF; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = f425($l1, ($l4 + 112) & 0xFFFFFFFF);
$l3 = $t234;
$t235 = $l1 + 544; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$t236 = f756(unpack('V', $__astroPHP_M, $t235)[1], $l8, $l7, 0, $l3);
$l3 = $t236;
$t237 = $l1 + 304; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$t238 = $l1 + 308; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
f757(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t237)[1], unpack('V', $__astroPHP_M, $t238)[1], $l6, $l8, 1068000);
$t239 = $l1 + 544; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$t240 = $l4 + 16; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$l9 = unpack('V', $__astroPHP_M, $t240)[1];
$t241 = $l4 + 20; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l10 = unpack('V', $__astroPHP_M, $t241)[1];
$t242 = f404(unpack('V', $__astroPHP_M, $t239)[1], $l6, $l8, $l9, $l10, $l9, $l10);
$l6 = $t242;
$t243 = $l1 + 544; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l1 = unpack('V', $__astroPHP_M, $t243)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 0, $l6);
$t244 = f405($l1, $l2, $l7, $l5, ($l4 + 72) & 0xFFFFFFFF, $l3);
$l1 = $t244;
break 2;
} while (false);
$t245 = $l4 + 124; $t246 = -4294967290; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
__st64($__astroPHP_M, $t245, $t246);
$t247 = $l4 + 120; $t248 = 1065272; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l4 + 116; $t250 = ($l2 + 7) & 0xFFFFFFFF; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroPHP_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroPHP_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$t251 = $l4 + 112; $t252 = ($l2 + 1) & 0xFFFFFFFF; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = f425($l1, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t253;
$t254 = $l1 + 544; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$l3 = unpack('V', $__astroPHP_M, $t254)[1];
$t255 = $l4 + 64; if ($t255 < 0 || $t255 + 8 > $__astroPHP_N) __oob($t255);
$t256 = $l4 + 224; $t257 = unpack('P', $__astroPHP_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
__st64($__astroPHP_M, $t256, $t257);
$t258 = $l4 + 56; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
$t259 = $l4 + 216; $t260 = unpack('P', $__astroPHP_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
__st64($__astroPHP_M, $t259, $t260);
$t261 = f411($l3, $l2, $l6, 0, $l5, 0, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t261;
$t262 = $l1 + 544; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$l1 = unpack('V', $__astroPHP_M, $t262)[1];
$t263 = $l4 + 228; $t264 = $l1; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$__astroPHP_M[$t263] = chr($t264 & 255); $__astroPHP_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroPHP_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroPHP_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l4 + 224; $t266 = 0; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255); $__astroPHP_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroPHP_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroPHP_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l4 + 216; $t268 = 4; if ($t267 < 0 || $t267 + 8 > $__astroPHP_N) __oob($t267);
__st64($__astroPHP_M, $t267, $t268);
$t269 = f405($l1, $l2, $l6, $l5, ($l4 + 216) & 0xFFFFFFFF, 0);
$l1 = $t269;
} while (false);
$t270 = $l0 + 4; $t271 = $l1; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255); $__astroPHP_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroPHP_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroPHP_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l0; $t273 = 1; if ($t272 < 0 || $t272 + 1 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255);
$__astroPHP_G0 = ($l4 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1394($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 548; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 308; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f746(($l3 + 24) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$l5 = 255;
$l6 = 0;
do {
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = f2825($l7, $l8, 1064964, 3);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
f522(($l3 + 16) & 0xFFFFFFFF, $l7, $l8, 3, 1068016);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f396(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1], 1064984, 3);
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = ((unpack('V', $__astroPHP_M, $t12)[1]) + 3) & 0xFFFFFFFF;
f757($l3, $l7, $l8, 3, $l5, 1068032);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = ((($l4 + $l5) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f406(unpack('V', $__astroPHP_M, $t13)[1], $l2, $l5, unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
$l6 = $t16;
$t17 = $l1 + 48; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 56; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l5) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
f747(($l3 + 32) & 0xFFFFFFFF, $l1);
$t20 = $l3 + 32; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l9 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 40; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l9; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$l5 = 7;
} while (false);
$t26 = $l0 + 4; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1395($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]) + 8; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 8; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = f693(($l1 + 8) & 0xFFFFFFFF, 1068052);
$l2 = $t6;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1396($l0) {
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
$l1 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346(($l1 + 16) & 0xFFFFFFFF, $l0);
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l0);
do {
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l10 = unpack('P', $__astroPHP_M, $t3)[1];
f775(($l1 + 8) & 0xFFFFFFFF, $l0);
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
f337($l0);
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 132);
if ($t7) { break 1; }
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
f337($l0);
$t9 = $l0 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 112; $t11 = 4294967295; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 108; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 104; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 100; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l7 = ($l10 & 0xFFFFFFFF);
$t18 = $l1 + 96; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = f425($l0, ($l1 + 96) & 0xFFFFFFFF);
$l8 = $t20;
$t21 = f413($l4, $l3);
$l9 = $t21;
$t22 = $l1 + 136; $t23 = 4294967295; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 132; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 128; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 124; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 120; $t31 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 116; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = f426($l0, ($l1 + 116) & 0xFFFFFFFF);
$l3 = $t34;
$t35 = $l0 + 544; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 144; $t37 = 7; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l1 + 148; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = f821($l4, $l2, $l6, ($l1 + 144) & 0xFFFFFFFF);
$l3 = $t40;
$t41 = $l0 + 544; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = f814(unpack('V', $__astroPHP_M, $t41)[1], $l2, $l6, 0, $l8, 1, $l3);
$l0 = $t42;
f376(($l1 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f348($l0, ($l1 + 16) & 0xFFFFFFFF);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 160) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1397($l0) {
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
$l1 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l0);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
f830(($l1 + 16) & 0xFFFFFFFF, $l0);
$t2 = $l0 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
f283($l0, 132);
$l4 = (($l4 > $l3)) ? $l4 : $l3;
$t5 = $l0 + 304; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 308; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f2784(($l1 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f2817($l1, unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1]);
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 44; $t11 = 4294967295; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 36; $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 32; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 28; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = f425($l0, ($l1 + 28) & 0xFFFFFFFF);
$l7 = $t18;
$t19 = $l0 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
f1367(($l1 + 48) & 0xFFFFFFFF, $l6, $l5);
$t20 = f821($l8, $l3, $l4, ($l1 + 48) & 0xFFFFFFFF);
$l3 = $t20;
$t21 = $l0 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = f814(unpack('V', $__astroPHP_M, $t21)[1], $l2, unpack('V', $__astroPHP_M, $t22)[1], 0, $l7, 1, $l3);
$l0 = $t23;
$__astroPHP_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1398($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
f1360(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 101);
if ($t2) { break 1; }
$t3 = $l1 + 312; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t3)[1];
if ($t4) { break 2; }
$t5 = $l2 + 40; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 24; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 20; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 3; }
do {
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (((((ord($__astroPHP_M[$t12])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t13) { break 1; }
$t14 = f400($l4, $l3, 45);
$t15 = ($t14 === 0);
if ($t15) { break 5; }
} while (false);
do {
$t16 = f693(($l2 + 20) & 0xFFFFFFFF, 1067844);
$t17 = $t16;
if ($t17) { break 1; }
$l5 = 0;
$t18 = f425($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t18;
break 6;
} while (false);
$l5 = 4;
$t19 = $l1 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 28; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 32; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = f819(unpack('V', $__astroPHP_M, $t19)[1], unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1]);
$l1 = $t22;
break 5;
} while (false);
$l5 = 3;
$t23 = f1362($l1, ($l6 & 0xFFFFFFFF), ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t23;
break 4;
} while (false);
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
f2596(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t24)[1]);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l5 = ord($__astroPHP_M[$t26]);
break 3;
} while (false);
f2967(0, 0, 1068068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 28; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l2 + 32; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = f412(unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1], $l4, $l3);
$l1 = $t30;
} while (false);
$t31 = $l0; $t32 = $l5; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1399($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = ($l3 <= $l2);
if ($t0) { break 1; }
$t1 = $l0 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 308; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f2784($l4, $l2, $l3, unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 12; $t6 = ($l5 + $l6) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = f687(($l4 + 8) & 0xFFFFFFFF);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = $l0 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f404(unpack('V', $__astroPHP_M, $t11)[1], $l2, $l3, $l5, $l6, $l5, $l6);
f286($l1, 0, $t12);
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1400($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 20; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 16; $t7 = ($l4 + 8) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 24) & 0xFFFFFFFF, 1060110, ($l4 + 16) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 24) & 0xFFFFFFFF);
$l3 = $t8;
f391(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1074241, 23);
$t9 = f437($l3, ($l4 + 24) & 0xFFFFFFFF);
$l3 = $t9;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1401($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 112; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 104; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 116; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l8 = unpack('P', $__astroPHP_M, $t7)[1];
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l5 = (((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF)) & 255;
$t9 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 5; } else { break 1; }
} while (false);
$t10 = ($l5 === 167);
if ($t10) { break 2; }
$t11 = ($l5 === 0);
if ($t11) { break 7; }
$t12 = ($l5 === 132);
if ($t12) { break 7; }
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 144; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l8 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l3 + 152; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l9 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 296; $t16 = $l9; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 288; $t18 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = (($l9 & 0xFFFFFFFF)) & 255;
if ($t19) { continue 4; }
break 6;
} while (false);
$t20 = f745($l1);
f286(($l3 + 104) & 0xFFFFFFFF, 0, $t20);
continue 3;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l6 = ((unpack('P', $__astroPHP_M, $t21)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t22 = ($l7 === 130);
if ($t22) { break 1; }
do {
$t23 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t23) { break 1; }
$t24 = ($l7 !== 96);
if ($t24) { break 5; }
f1394(($l3 + 88) & 0xFFFFFFFF, $l1, $l5);
do {
$t25 = $l3 + 88; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l5 = ord($__astroPHP_M[$t25]);
$t26 = ($l5 === 255);
if ($t26) { break 1; }
$t27 = $l3 + 92; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
f286(($l3 + 104) & 0xFFFFFFFF, $l5, unpack('V', $__astroPHP_M, $t27)[1]);
continue 5;
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t28 = $l3 + 144; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l8 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l3 + 152; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l8; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
continue 4;
} while (false);
$t34 = $l1 + 304; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l8 = unpack('P', $__astroPHP_M, $t35)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t36 = $l3 + 144; $t37 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l6) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 148; $t39 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = f693(($l3 + 144) & 0xFFFFFFFF, 1068060);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = f755($l1, $l5, 1);
$l5 = $t42;
break 2;
} while (false);
f1393(($l3 + 80) & 0xFFFFFFFF, $l1, $l5, 1);
$t43 = $l3 + 84; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l5 = unpack('V', $__astroPHP_M, $t43)[1];
} while (false);
f286(($l3 + 104) & 0xFFFFFFFF, 1, $l5);
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ord($__astroPHP_M[$t44]);
if ($t45) { continue 3; }
$t46 = f724($l4);
$t47 = $l3 + 144; $t48 = $t46; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
f542(($l3 + 144) & 0xFFFFFFFF);
f761(($l3 + 144) & 0xFFFFFFFF, $l1);
$t49 = $l3 + 144; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l8 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l3 + 152; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 296; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l8; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
continue 3;
} while (false);
$t55 = f751($l1, $l5, 1);
f286(($l3 + 104) & 0xFFFFFFFF, 2, $t55);
$t56 = $l1 + 296; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = ord($__astroPHP_M[$t56]);
if ($t57) { continue 2; }
$t58 = f724($l4);
$t59 = $l3 + 144; $t60 = $t58; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
f542(($l3 + 144) & 0xFFFFFFFF);
f761(($l3 + 144) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 144; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l8 = unpack('P', $__astroPHP_M, $t61)[1];
$t62 = $l3 + 152; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 296; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l1 + 288; $t66 = $l8; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
continue 2;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
do {
$t67 = f334($l1, 102);
$t68 = $t67;
if ($t68) { break 1; }
f830(($l3 + 96) & 0xFFFFFFFF, $l1);
$t69 = $l3 + 96; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = $l3 + 100; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
f1367(($l3 + 144) & 0xFFFFFFFF, ord($__astroPHP_M[$t69]), unpack('V', $__astroPHP_M, $t70)[1]);
f780($l1, 132);
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 548; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = f821(unpack('V', $__astroPHP_M, $t71)[1], $l5, unpack('V', $__astroPHP_M, $t72)[1], ($l3 + 144) & 0xFFFFFFFF);
f286(($l3 + 104) & 0xFFFFFFFF, 3, $t73);
break 2;
} while (false);
$t74 = f750($l1, $l5);
f286(($l3 + 104) & 0xFFFFFFFF, 4, $t74);
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t75 = $l3 + 144; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l8 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = $l3 + 152; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 296; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l1 + 288; $t80 = $l8; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f243($l1);
} while (false);
f780($l1, 132);
f2604(($l3 + 72) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
$t81 = $l3 + 76; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$t83 = $l3 + 72; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l6 = ((unpack('V', $__astroPHP_M, $t83)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t84 = ($l5 === 0);
if ($t84) { break 1; }
$t85 = $l5; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$t86 = ord($__astroPHP_M[$t85]);
if ($t86) { break 1; }
$t87 = (($l6 + 4294967292) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l5 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l5 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l6 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l3 + 144; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l5 + 12; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = $l3 + 148; $t93 = ($l6 + (unpack('V', $__astroPHP_M, $t91)[1])) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t94 = f748(($l3 + 144) & 0xFFFFFFFF);
$l6 = $t94;
$l5 = ($l6 + 4294967287) & 0xFFFFFFFF;
$t95 = ($l5 > 23);
if ($t95) { break 2; }
$t96 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t96) { continue 1; }
break;
}
} while (false);
$t97 = ($l6 !== 4294967295);
if ($t97) { break 1; }
f723(($l3 + 64) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t98 = $l3 + 108; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = ((unpack('V', $__astroPHP_M, $t98)[1]) !== 1);
if ($t99) { break 1; }
f723(($l3 + 56) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t100 = $l3 + 56; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$l5 = ord($__astroPHP_M[$t100]);
$t101 = ($l5 === 255);
if ($t101) { break 2; }
$t102 = $l3 + 60; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l7 = unpack('V', $__astroPHP_M, $t102)[1];
$l6 = 32;
do {
do {
do {
$t103 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { break 2; } elseif ($t103 === 1) { break 1; } else { break 3; }
} while (false);
$l6 = 33;
} while (false);
$t104 = $l0; $t105 = $l6; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l0 + 4; $t107 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
break 4;
} while (false);
f286(($l3 + 104) & 0xFFFFFFFF, $l5, $l7);
} while (false);
f2604(($l3 + 48) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t108 = $l3 + 52; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l6 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = $l3 + 48; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l5 = unpack('V', $__astroPHP_M, $t109)[1];
f2604(($l3 + 40) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
do {
do {
$t110 = ($l6 === 0);
if ($t110) { break 1; }
$t111 = ($l5 === 0);
if ($t111) { break 1; }
$t112 = $l3 + 44; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l6 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = ($l6 === 0);
if ($t113) { break 1; }
$t114 = $l3 + 40; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l7 = ((((unpack('V', $__astroPHP_M, $t114)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t115 = $l7;
if ($t115) { break 2; }
} while (false);
f2786(($l3 + 16) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
$t116 = $l3 + 20; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l5 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l3 + 16; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l6 = unpack('V', $__astroPHP_M, $t117)[1];
break 2;
} while (false);
f2577(($l3 + 32) & 0xFFFFFFFF, $l5);
$t118 = $l3 + 32; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l6 = unpack('V', $__astroPHP_M, $t118)[1];
f2577(($l3 + 24) & 0xFFFFFFFF, $l7);
$t119 = $l3 + 28; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l5 = unpack('V', $__astroPHP_M, $t119)[1];
} while (false);
f2786(($l3 + 8) & 0xFFFFFFFF, $l6);
$t120 = $l3 + 128; $t121 = 4294967295; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 8; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l3 + 120; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
f2786($l3, $l5);
$t125 = $l3 + 140; $t126 = 4294967295; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l3 + 132; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l1 + 544; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l1 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = $l3 + 112; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = $l3 + 152; $t133 = unpack('P', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$t134 = $l3 + 104; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
$t135 = $l3 + 144; $t136 = unpack('P', $__astroPHP_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
__st64($__astroPHP_M, $t135, $t136);
$t137 = f812($l1, $l6, $l5, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF);
$l1 = $t137;
$t138 = $l0; $t139 = 33; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
$t140 = $l0 + 4; $t141 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
break 2;
} while (false);
f2988(1068084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

