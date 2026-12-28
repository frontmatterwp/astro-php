<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10611 {
public static function f10611($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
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
C9176::f9176(($l2 + 80) & 0xFFFFFFFF, $l1, 1206194, 4);
do {
$t5 = $l2 + 80; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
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
$t16 = $l2 + 80; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 80) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t17 = ($l4 === 4294967295);
if ($t17) { break 1; }
$t18 = $l1 + 5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1204329, 6);
do {
$t23 = $l2 + 112; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 4294967295);
if ($t24) { break 1; }
$t25 = $l1 + 5; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 28; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 24; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 20; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l2 + 112; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
$t35 = ($l4 === 4294967295);
if ($t35) { break 2; }
$t36 = $l1 + 5; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l3 = ord($__astroCompiler_M[$t36]);
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l6 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l7 = unpack('V', $__astroCompiler_M, $t40)[1];
C9176::f9176(($l2 + 144) & 0xFFFFFFFF, $l1, 1206377, 7);
do {
$t41 = $l2 + 144; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) === 4294967295);
if ($t42) { break 1; }
$t43 = $l1 + 5; $t44 = $l3; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l4 + 28; $t47 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4 + 24; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l4 + 20; $t51 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$t52 = $l2 + 144; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
C7422::f7422(($l2 + 144) & 0xFFFFFFFF);
$t53 = ($l4 === 4294967295);
if ($t53) { break 3; }
C9064::f9064(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t54 = $l2 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) !== 4294967294);
if ($t55) { break 1; }
$t56 = $l2 + 48; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 5; $t58 = ord($__astroCompiler_M[$t56]); if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$t59 = $l0 + 4; $t60 = 6; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$t61 = $l0; $t62 = 4294967294; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
break 7;
} while (false);
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
C9066::f9066(($l2 + 44) & 0xFFFFFFFF, $l1);
$t63 = C10454::f10454(($l2 + 44) & 0xFFFFFFFF);
$l4 = $t63;
C9062::f9062(($l2 + 44) & 0xFFFFFFFF, $l1);
$l4 = $l4 & 255;
$t64 = $l2 + 44; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ((unpack('V', $__astroCompiler_M, $t64)[1]) === 4294967294);
if ($t65) { break 4; }
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t66 = $l2 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l2 + 32; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l6 = unpack('V', $__astroCompiler_M, $t67)[1];
C10468::f10468(($l2 + 44) & 0xFFFFFFFF, $l1);
$t68 = $l2 + 48; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = unpack('V', $__astroCompiler_M, $t68)[1];
do {
$t69 = $l2 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l3 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l3 === 4294967295);
if ($t70) { break 1; }
$t71 = $l2 + 60; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l2 + 52; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l2 + 68; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 28; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0 + 8; $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 4; $t83 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = 4294967295; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 7;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l1);
$t86 = $l2 + 24; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l2 + 28; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 44) & 0xFFFFFFFF, 5, unpack('V', $__astroCompiler_M, $t86)[1], unpack('V', $__astroCompiler_M, $t87)[1]);
$t88 = $l2 + 16; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l3 = unpack('V', $__astroCompiler_M, $t88)[1];
$l7 = ($l3) ? $l3 : 1198568;
$t89 = $l2 + 20; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t89)[1]) : 1;
$t90 = C716::f716($l7, $l3, 1199315, 4);
$t91 = $t90;
if ($t91) { break 5; }
do {
$t92 = C716::f716($l7, $l3, 1199319, 5);
$t93 = $t92;
if ($t93) { break 1; }
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, $l1);
$t94 = $l2 + 8; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$l8 = unpack('P', $__astroCompiler_M, $t94)[1];
$t95 = $l0 + 32; $t96 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 28; $t98 = $l6; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 8; $t100 = $l8; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l0; $t102 = 12884901887; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
break 7;
} while (false);
$t103 = $l0 + 5; $t104 = $l4; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = $l0 + 4; $t106 = 9; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l0; $t108 = 4294967294; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
break 6;
} while (false);
$t109 = $l0; $t110 = 4294967294; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 4; $t112 = 3; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255);
break 5;
} while (false);
$t113 = $l0; $t114 = 4294967294; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 4; $t116 = 4; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
break 4;
} while (false);
$t117 = $l0; $t118 = 4294967294; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 4; $t120 = 5; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255);
break 3;
} while (false);
$t121 = $l2 + 48; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 5; $t123 = ord($__astroCompiler_M[$t121]); if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
$t124 = $l0 + 4; $t125 = $l4; if ($t124 < 0 || $t124 + 1 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255);
$t126 = $l0; $t127 = 4294967294; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
$t128 = $l0 + 5; $t129 = $l4; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255);
$t130 = $l0 + 4; $t131 = 8; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
$t132 = $l0; $t133 = 4294967294; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
