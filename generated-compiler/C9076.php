<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9076 {
public static function f9076($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l2 = ($__astroCompiler_G0 - 336) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 264) & 0xFFFFFFFF, $l1, 1204648, 3);
do {
$t5 = $l2 + 264; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 288; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 192; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 280; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 184; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 272; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 176; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 264; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l20 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 168; $t27 = $l20; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
C7422::f7422(($l2 + 168) & 0xFFFFFFFF);
do {
do {
$t28 = ((($l20 & 0xFFFFFFFF)) === 4294967295);
if ($t28) { break 1; }
C10502::f10502(($l2 + 264) & 0xFFFFFFFF, $l1);
$t29 = $l2 + 268; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 168; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l2 + 276; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 176; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l2 + 284; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l2 + 184; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
do {
$t38 = $l2 + 264; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l4 === 4294967294);
if ($t39) { break 1; }
$t40 = $l2 + 296; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 32; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 288; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 24; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 184; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 20; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 176; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 12; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 168; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l0; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 3;
} while (false);
$t57 = $l2 + 168; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 104; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 176; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l2 + 112; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 184; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 120; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 132; $t67 = 0; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 124; $t69 = 17179869184; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
C7491::f7491(($l2 + 264) & 0xFFFFFFFF, 1212628);
$t70 = 0 + 1204312; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 136; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = 0 + 1204320; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 144; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 272; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 160; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 264; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l2 + 152; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$l8 = ((($l2 + 104) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = ($l2 + 172) & 0xFFFFFFFF;
$l9 = ((($l2 + 264) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l10 = ((($l2 + 304) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ($l2 + 152) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t82 = $l1 + 5; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$l5 = ord($__astroCompiler_M[$t82]);
$t83 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l4 + 28; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l6 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l4 + 24; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l7 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l4 + 20; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l13 = unpack('V', $__astroCompiler_M, $t86)[1];
C7511::f7511(($l2 + 72) & 0xFFFFFFFF, $l1);
$t87 = $l2 + 76; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l14 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l2 + 72; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l15 = unpack('V', $__astroCompiler_M, $t88)[1];
C10468::f10468(($l2 + 304) & 0xFFFFFFFF, $l1);
$t89 = $l2 + 308; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l4 = unpack('V', $__astroCompiler_M, $t89)[1];
do {
do {
do {
$t90 = $l2 + 304; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l16 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = ($l16 === 4294967295);
if ($t91) { break 1; }
$t92 = $l10 + 8; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l9 + 8; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l10; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l9; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l2 + 328; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l2 + 292; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l2 + 272; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 268; $t104 = $l16; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 264; $t106 = 4294967295; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 64) & 0xFFFFFFFF, $l4);
$t107 = $l2 + 64; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l2 + 68; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C7513::f7513(($l2 + 56) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF, 3, unpack('V', $__astroCompiler_M, $t107)[1], unpack('V', $__astroCompiler_M, $t108)[1]);
$l17 = 1;
do {
$t109 = $l2 + 56; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l16 = unpack('V', $__astroCompiler_M, $t109)[1];
$l18 = ($l16) ? $l16 : 1198568;
$t110 = $l2 + 60; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l16 = ($l16) ? (unpack('V', $__astroCompiler_M, $t110)[1]) : 1;
$t111 = C716::f716($l18, $l16, 1204670, 3);
$t112 = $t111;
if ($t112) { break 1; }
$l17 = 2;
$t113 = C716::f716($l18, $l16, 1204668, 2);
$t114 = $t113;
if ($t114) { break 1; }
C7514::f7514(($l2 + 48) & 0xFFFFFFFF, $l4);
$t115 = $l2 + 296; $t116 = $l14; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 292; $t118 = $l15; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2 + 264; $t120 = 12884901887; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l2 + 48; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l2 + 272; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
break 2;
} while (false);
do {
do {
$t124 = ($l12 === 1);
if ($t124) { break 1; }
$l19 = $l17;
break 2;
} while (false);
$t125 = ($l17 === $l19);
if ($t125) { break 1; }
C7514::f7514(($l2 + 40) & 0xFFFFFFFF, $l4);
$t126 = $l2 + 296; $t127 = $l14; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l2 + 292; $t129 = $l15; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l2 + 264; $t131 = 12884901887; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l2 + 40; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
$t133 = $l2 + 272; $t134 = unpack('P', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__st64($__astroCompiler_M, $t133, $t134);
$l12 = 1;
break 2;
} while (false);
C10502::f10502(($l2 + 264) & 0xFFFFFFFF, $l1);
$l12 = 1;
$t135 = $l2 + 264; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = ((unpack('V', $__astroCompiler_M, $t135)[1]) === 4294967294);
if ($t136) { break 2; }
} while (false);
$t137 = $l1 + 5; $t138 = $l5; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
$t139 = $l1; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l4 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l4 + 28; $t141 = $l6; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l4 + 24; $t143 = $l7; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l4 + 20; $t145 = $l13; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 168) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF, 36);
do {
do {
do {
do {
$t146 = $l2 + 168; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = ((unpack('V', $__astroCompiler_M, $t146)[1]) !== 4294967294);
if ($t147) { break 1; }
$t148 = $l3 + 16; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l2 + 224; $t150 = unpack('V', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l3 + 8; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l2 + 216; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l3; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l2 + 208; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l2 + 132; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$t158 = unpack('V', $__astroCompiler_M, $t157)[1];
if ($t158) { break 4; }
C10478::f10478(($l2 + 264) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
C9908::f9908(($l2 + 124) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
$t159 = $l2 + 104; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = ((unpack('V', $__astroCompiler_M, $t159)[1]) < 352);
if ($t160) { break 2; }
break 4;
} while (false);
C9464::f9464(($l2 + 168) & 0xFFFFFFFF);
do {
$t161 = $l2 + 132; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$t162 = ((unpack('V', $__astroCompiler_M, $t161)[1]) !== 1);
if ($t162) { break 1; }
$t163 = $l2 + 132; $t164 = 0; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l2 + 128; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l1 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = $l1; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l4 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = ($l4 === 4294967295);
if ($t167) { break 3; }
$t168 = $l0 + 4; $t169 = $l4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l0; $t171 = 4294967294; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l1 + 12; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 16; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l1 + 4; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 8; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
C11088::f11088(($l2 + 136) & 0xFFFFFFFF);
C9564::f9564(($l2 + 124) & 0xFFFFFFFF);
C9316::f9316(($l2 + 104) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t178 = (($l12 & 1) === 0);
if ($t178) { break 1; }
$t179 = $l2 + 132; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 16; $t181 = unpack('V', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l2 + 124; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 8; $t184 = unpack('P', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
$t185 = $l0; $t186 = 4294967294; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l0 + 4; $t188 = (($l19 === 1)) ? 353 : 354; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
C11088::f11088(($l2 + 136) & 0xFFFFFFFF);
C9316::f9316(($l2 + 104) & 0xFFFFFFFF);
break 7;
} while (false);
$t189 = $l2 + 120; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 20; $t191 = unpack('V', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l2 + 112; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 12; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l2 + 104; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 4; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l0; $t199 = 4294967294; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
C11088::f11088(($l2 + 136) & 0xFFFFFFFF);
C9564::f9564(($l2 + 124) & 0xFFFFFFFF);
break 6;
} while (false);
C10484::f10484(($l2 + 304) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 1);
C9222::f9222(($l2 + 32) & 0xFFFFFFFF, $l8);
$t200 = $l2 + 304; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
$t201 = $l2 + 264; $t202 = unpack('P', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
__st64($__astroCompiler_M, $t201, $t202);
$t203 = $l2 + 312; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$t204 = $l2 + 272; $t205 = unpack('V', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 32; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
$t207 = $l2 + 276; $t208 = unpack('P', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
__st64($__astroCompiler_M, $t207, $t208);
C10482::f10482(($l2 + 24) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF, 0);
break 2;
} while (false);
C11809::f11809(1216556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t209 = $l2 + 208; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = ((unpack('V', $__astroCompiler_M, $t209)[1]) >= 352);
if ($t210) { break 1; }
$t211 = $l2 + 216; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$t212 = $l2 + 240; $t213 = unpack('V', $__astroCompiler_M, $t211)[1]; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$__astroCompiler_M[$t212] = chr($t213 & 255); $__astroCompiler_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroCompiler_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroCompiler_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l2 + 208; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
$t215 = $l2 + 232; $t216 = unpack('P', $__astroCompiler_M, $t214)[1]; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
__st64($__astroCompiler_M, $t215, $t216);
$t217 = $l2 + 224; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l6 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l2 + 248; $t219 = $l6; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l2 + 220; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$l7 = unpack('V', $__astroCompiler_M, $t220)[1];
$t221 = $l2 + 244; $t222 = $l7; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
C10484::f10484(($l2 + 252) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 1);
C10433::f10433(($l2 + 264) & 0xFFFFFFFF, ($l2 + 252) & 0xFFFFFFFF);
C9222::f9222(($l2 + 16) & 0xFFFFFFFF, ($l2 + 244) & 0xFFFFFFFF);
$t223 = $l2 + 264; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l2 + 304; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l2 + 272; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = $l2 + 312; $t228 = unpack('V', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l2 + 16; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l2 + 316; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l2 + 148; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$t233 = ((unpack('V', $__astroCompiler_M, $t232)[1]) === 0);
if ($t233) { break 3; }
$t234 = C10395::f10395($l11, ($l2 + 304) & 0xFFFFFFFF);
$l20 = $t234;
$t235 = $l2 + 140; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l13 = unpack('V', $__astroCompiler_M, $t235)[1];
$l4 = $l13 & (($l20 & 0xFFFFFFFF));
$l21 = __mul64(((__shru64($l20, 25)) & 127), 72340172838076673);
$t236 = $l2 + 300; $t237 = ($l2 + 304) & 0xFFFFFFFF; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l2 + 268; $t239 = ($l2 + 136) & 0xFFFFFFFF; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l2 + 264; $t241 = ($l2 + 300) & 0xFFFFFFFF; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
$l14 = 0;
$t242 = $l2 + 136; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l5 = unpack('V', $__astroCompiler_M, $t242)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t243 = (($l5 + $l4) & 0xFFFFFFFF); if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
$l22 = unpack('P', $__astroCompiler_M, $t243)[1];
$l20 = $l22 ^ $l21;
$l20 = (($l20 ^ -1) & (__add64($l20, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t244 = ($l20 === 0);
if ($t244) { break 2; }
$l16 = ((((((__ctz64($l20)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l13;
$t245 = C10401::f10401(($l2 + 264) & 0xFFFFFFFF, $l16);
$t246 = $t245;
if ($t246) { break 5; }
$l20 = (__add64($l20, -1)) & $l20;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t247 = (((int)(((($l22 & ($l22 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t247) { break 4; }
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l4 = (($l4 + $l14) & 0xFFFFFFFF) & $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t248 = $l2 + 224; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$t249 = $l2 + 280; $t250 = unpack('V', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$__astroCompiler_M[$t249] = chr($t250 & 255); $__astroCompiler_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroCompiler_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroCompiler_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$t251 = $l2 + 216; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l2 + 272; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l2 + 208; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l2 + 264; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
C9908::f9908(($l2 + 124) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t257 = (((($l5 + (__mul32(((0 - $l16) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$l4 = unpack('V', $__astroCompiler_M, $t257)[1];
$t258 = $l2 + 132; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$l5 = unpack('V', $__astroCompiler_M, $t258)[1];
$t259 = ($l4 >= $l5);
if ($t259) { break 1; }
do {
$t260 = $l2 + 128; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l4 = ((unpack('V', $__astroCompiler_M, $t260)[1]) + (__mul32($l4, 20))) & 0xFFFFFFFF;
$t261 = $l4; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$t262 = ((unpack('V', $__astroCompiler_M, $t261)[1]) >= 352);
if ($t262) { break 1; }
$t263 = C8870::f8870(($l2 + 252) & 0xFFFFFFFF);
C10546::f10546($l4, $t263);
} while (false);
C8990::f8990(($l2 + 304) & 0xFFFFFFFF);
C9375::f9375(($l2 + 252) & 0xFFFFFFFF);
C7468::f7468(($l2 + 244) & 0xFFFFFFFF);
break 3;
} while (false);
C11779::f11779($l4, $l5, 1216540);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t264 = $l2 + 320; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$t265 = $l2 + 280; $t266 = unpack('V', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l2 + 312; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l2 + 272; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l2 + 304; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l2 + 264; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l2 + 132; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
C10482::f10482(($l2 + 8) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t273)[1]);
$t274 = $l2 + 260; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$t275 = $l2 + 272; $t276 = unpack('V', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = $l2 + 252; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
$t278 = $l2 + 264; $t279 = unpack('P', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
__st64($__astroCompiler_M, $t278, $t279);
$t280 = $l2 + 280; $t281 = $l6; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$__astroCompiler_M[$t280] = chr($t281 & 255); $__astroCompiler_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroCompiler_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroCompiler_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$t282 = $l2 + 276; $t283 = $l7; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$__astroCompiler_M[$t282] = chr($t283 & 255); $__astroCompiler_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroCompiler_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroCompiler_M[$t282 + 3] = chr(($t283 >> 24) & 255);
C9908::f9908(($l2 + 124) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
} while (false);
C9375::f9375(($l2 + 232) & 0xFFFFFFFF);
$t284 = $l2 + 208; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$t285 = ((unpack('V', $__astroCompiler_M, $t284)[1]) <= 351);
if ($t285) { break 1; }
C9316::f9316(($l2 + 208) & 0xFFFFFFFF);
} while (false);
$t286 = $l2 + 168; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$t287 = ((unpack('V', $__astroCompiler_M, $t286)[1]) === 4294967294);
if ($t287) { continue 1; }
C9464::f9464(($l2 + 168) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10502::f10502(($l2 + 264) & 0xFFFFFFFF, $l1);
$t288 = $l2 + 268; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
$t289 = $l2 + 168; $t290 = unpack('P', $__astroCompiler_M, $t288)[1]; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
__st64($__astroCompiler_M, $t289, $t290);
$t291 = $l2 + 276; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
$t292 = $l2 + 176; $t293 = unpack('P', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
__st64($__astroCompiler_M, $t292, $t293);
$t294 = $l2 + 284; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$t295 = $l2 + 184; $t296 = unpack('V', $__astroCompiler_M, $t294)[1]; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
do {
$t297 = $l2 + 264; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$l1 = unpack('V', $__astroCompiler_M, $t297)[1];
$t298 = ($l1 === 4294967294);
if ($t298) { break 1; }
$t299 = $l2 + 296; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$t300 = $l0 + 32; $t301 = unpack('V', $__astroCompiler_M, $t299)[1]; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$__astroCompiler_M[$t300] = chr($t301 & 255); $__astroCompiler_M[$t300 + 1] = chr(($t301 >> 8) & 255); $__astroCompiler_M[$t300 + 2] = chr(($t301 >> 16) & 255); $__astroCompiler_M[$t300 + 3] = chr(($t301 >> 24) & 255);
$t302 = $l2 + 288; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 24; $t304 = unpack('P', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
__st64($__astroCompiler_M, $t303, $t304);
$l4 = ($l0 + 4) & 0xFFFFFFFF;
$t305 = $l2 + 184; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$t306 = $l4 + 16; $t307 = unpack('V', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$__astroCompiler_M[$t306] = chr($t307 & 255); $__astroCompiler_M[$t306 + 1] = chr(($t307 >> 8) & 255); $__astroCompiler_M[$t306 + 2] = chr(($t307 >> 16) & 255); $__astroCompiler_M[$t306 + 3] = chr(($t307 >> 24) & 255);
$t308 = $l2 + 176; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l4 + 8; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l2 + 168; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l4; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
$t314 = $l0; $t315 = $l1; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$__astroCompiler_M[$t314] = chr($t315 & 255); $__astroCompiler_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroCompiler_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroCompiler_M[$t314 + 3] = chr(($t315 >> 24) & 255);
break 2;
} while (false);
$t316 = $l2 + 168; if ($t316 < 0 || $t316 + 8 > $__astroCompiler_N) __oob($t316);
$t317 = $l2 + 80; $t318 = unpack('P', $__astroCompiler_M, $t316)[1]; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
__st64($__astroCompiler_M, $t317, $t318);
$t319 = $l2 + 176; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
$t320 = $l2 + 88; $t321 = unpack('P', $__astroCompiler_M, $t319)[1]; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
__st64($__astroCompiler_M, $t320, $t321);
$t322 = $l2 + 184; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$t323 = $l2 + 96; $t324 = unpack('V', $__astroCompiler_M, $t322)[1]; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$__astroCompiler_M[$t323] = chr($t324 & 255); $__astroCompiler_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroCompiler_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroCompiler_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$t325 = C7522::f7522(20);
$l1 = $t325;
$t326 = $l0 + 8; $t327 = $l1; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$__astroCompiler_M[$t326] = chr($t327 & 255); $__astroCompiler_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroCompiler_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroCompiler_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l0; $t329 = 1516123455486; if ($t328 < 0 || $t328 + 8 > $__astroCompiler_N) __oob($t328);
__st64($__astroCompiler_M, $t328, $t329);
$t330 = $l2 + 96; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$t331 = $l1 + 16; $t332 = unpack('V', $__astroCompiler_M, $t330)[1]; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$__astroCompiler_M[$t331] = chr($t332 & 255); $__astroCompiler_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroCompiler_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroCompiler_M[$t331 + 3] = chr(($t332 >> 24) & 255);
$t333 = $l2 + 88; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
$t334 = $l1 + 8; $t335 = unpack('P', $__astroCompiler_M, $t333)[1]; if ($t334 < 0 || $t334 + 8 > $__astroCompiler_N) __oob($t334);
__st64($__astroCompiler_M, $t334, $t335);
$t336 = $l2 + 80; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
$t337 = $l1; $t338 = unpack('P', $__astroCompiler_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
__st64($__astroCompiler_M, $t337, $t338);
} while (false);
$__astroCompiler_G0 = ($l2 + 336) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
