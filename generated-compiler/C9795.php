<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9795 {
public static function f9795($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 36; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 32; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l6 = $l2;
$l7 = $l3;
do {
$t4 = ($l3 !== 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
C7513::f7513(($l5 + 24) & 0xFFFFFFFF, ($l5 + 54) & 0xFFFFFFFF, 26, $l6, $l7);
do {
do {
do {
do {
$t7 = $l5 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$l7 = ($l6) ? $l6 : 1198568;
$t8 = $l5 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = ($l6) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : 1;
$t9 = C716::f716($l7, $l6, 1217735, 3);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = C716::f716($l7, $l6, 1217738, 10);
$t12 = $t11;
if ($t12) { break 1; }
do {
$t13 = C716::f716($l7, $l6, 1208215, 9);
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = C716::f716($l7, $l6, 1218732, 6);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = C716::f716($l7, $l6, 1203900, 21);
$t18 = $t17;
if ($t18) { break 1; }
do {
$t19 = C716::f716($l7, $l6, 1218738, 26);
$t20 = $t19;
if ($t20) { break 1; }
do {
$t21 = C716::f716($l7, $l6, 1218764, 19);
$t22 = $t21;
if ($t22) { break 1; }
do {
$t23 = C716::f716($l7, $l6, 1218783, 19);
$t24 = $t23;
if ($t24) { break 1; }
$l6 = $l2;
$l7 = $l3;
do {
$t25 = ($l3 !== 4294967295);
if ($t25) { break 1; }
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l7 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
} while (false);
$t28 = C7387::f7387($l6, $l7, 45);
$l7 = $t28;
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
do {
$t30 = $l7;
if ($t30) { break 1; }
C7514::f7514(($l5 + 16) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF);
$t31 = $l5 + 128; $t32 = 11; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 132; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
C9024::f9024(($l5 + 156) & 0xFFFFFFFF, $l4, ($l5 + 128) & 0xFFFFFFFF);
C8970::f8970($l6, ($l5 + 156) & 0xFFFFFFFF);
} while (false);
$t36 = $l5 + 136; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l5 + 128; $t39 = 17179869184; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
C9815::f9815(($l5 + 156) & 0xFFFFFFFF, $l4, ($l5 + 128) & 0xFFFFFFFF, $l6, 0);
do {
$t40 = $l5 + 156; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l6 === 4294967294);
if ($t41) { break 1; }
$t42 = $l5 + 184; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 28; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l5 + 176; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 20; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l5 + 168; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l5 + 160; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C282::f282(($l5 + 128) & 0xFFFFFFFF);
break 11;
} while (false);
C9217::f9217(($l5 + 8) & 0xFFFFFFFF, $l2, $l3);
$t56 = $l5 + 136; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l5 + 48; $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 128; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l8 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 40; $t61 = $l8; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l5 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 8; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l0 + 4; $t66 = 29; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l0 + 16; $t68 = $l8; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l0 + 24; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0; $t72 = 4294967294; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 11;
} while (false);
C11159::f11159(($l5 + 156) & 0xFFFFFFFF, $l4);
$t73 = $l5 + 168; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l5 + 128; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 176; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l5 + 136; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l5 + 180; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l6 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l5 + 164; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l2 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l5 + 160; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l3 = unpack('V', $__astroCompiler_M, $t81)[1];
do {
$t82 = $l5 + 156; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l7 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l7 === 4294967294);
if ($t83) { break 1; }
$t84 = $l5 + 184; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$l8 = unpack('P', $__astroCompiler_M, $t84)[1];
$t85 = $l5 + 136; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 20; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l5 + 128; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 12; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l0 + 28; $t92 = $l8; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l0 + 24; $t94 = $l6; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 8; $t96 = $l2; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 4; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 10;
} while (false);
$t101 = $l5 + 128; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l5 + 40; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l5 + 136; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l5 + 48; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l7 = 22;
break 8;
} while (false);
C11159::f11159(($l5 + 156) & 0xFFFFFFFF, $l4);
$t107 = $l5 + 168; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l5 + 128; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l5 + 176; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l5 + 136; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l5 + 180; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l6 = unpack('V', $__astroCompiler_M, $t113)[1];
$t114 = $l5 + 164; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l2 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l5 + 160; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l3 = unpack('V', $__astroCompiler_M, $t115)[1];
do {
$t116 = $l5 + 156; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l7 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l7 === 4294967294);
if ($t117) { break 1; }
$t118 = $l5 + 184; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$l8 = unpack('P', $__astroCompiler_M, $t118)[1];
$t119 = $l5 + 136; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 20; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l5 + 128; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 12; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l0 + 28; $t126 = $l8; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l0 + 24; $t128 = $l6; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0 + 8; $t130 = $l2; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 4; $t132 = $l3; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0; $t134 = $l7; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
break 9;
} while (false);
$t135 = $l5 + 128; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l5 + 40; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l5 + 136; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$t139 = $l5 + 48; $t140 = unpack('V', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$l7 = 21;
break 7;
} while (false);
C11159::f11159(($l5 + 156) & 0xFFFFFFFF, $l4);
$t141 = $l5 + 168; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l5 + 128; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l5 + 176; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l5 + 136; $t146 = unpack('V', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l5 + 180; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l6 = unpack('V', $__astroCompiler_M, $t147)[1];
$t148 = $l5 + 164; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l2 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = $l5 + 160; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l3 = unpack('V', $__astroCompiler_M, $t149)[1];
do {
$t150 = $l5 + 156; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l7 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = ($l7 === 4294967294);
if ($t151) { break 1; }
$t152 = $l5 + 184; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$l8 = unpack('P', $__astroCompiler_M, $t152)[1];
$t153 = $l5 + 136; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 20; $t155 = unpack('V', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l5 + 128; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 12; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l0 + 28; $t160 = $l8; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l0 + 24; $t162 = $l6; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l0 + 8; $t164 = $l2; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0 + 4; $t166 = $l3; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0; $t168 = $l7; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
break 8;
} while (false);
$t169 = $l5 + 128; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l5 + 40; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l5 + 136; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$t173 = $l5 + 48; $t174 = unpack('V', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$l7 = 20;
break 6;
} while (false);
C11159::f11159(($l5 + 156) & 0xFFFFFFFF, $l4);
$t175 = $l5 + 168; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l5 + 128; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l5 + 176; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = $l5 + 136; $t180 = unpack('V', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l5 + 180; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l6 = unpack('V', $__astroCompiler_M, $t181)[1];
$t182 = $l5 + 164; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$l2 = unpack('V', $__astroCompiler_M, $t182)[1];
$t183 = $l5 + 160; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l3 = unpack('V', $__astroCompiler_M, $t183)[1];
do {
$t184 = $l5 + 156; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l7 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = ($l7 === 4294967294);
if ($t185) { break 1; }
$t186 = $l5 + 184; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$l8 = unpack('P', $__astroCompiler_M, $t186)[1];
$t187 = $l5 + 136; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 20; $t189 = unpack('V', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l5 + 128; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 12; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = $l0 + 28; $t194 = $l8; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l0 + 24; $t196 = $l6; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l0 + 8; $t198 = $l2; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l0 + 4; $t200 = $l3; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l0; $t202 = $l7; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
break 7;
} while (false);
$t203 = $l5 + 128; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l5 + 40; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l5 + 136; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = $l5 + 48; $t208 = unpack('V', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$l7 = 19;
break 5;
} while (false);
C10884::f10884(($l5 + 156) & 0xFFFFFFFF, $l4);
$t209 = $l5 + 164; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$l2 = unpack('V', $__astroCompiler_M, $t209)[1];
$t210 = $l5 + 160; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$l3 = unpack('V', $__astroCompiler_M, $t210)[1];
do {
$t211 = $l5 + 156; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l6 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = ($l6 === 4294967294);
if ($t212) { break 1; }
$t213 = $l5 + 184; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 28; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l5 + 176; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 20; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l5 + 168; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 12; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l0 + 8; $t223 = $l2; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l0 + 4; $t225 = $l3; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l0; $t227 = $l6; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
break 6;
} while (false);
$l7 = 23;
break 4;
} while (false);
C9092::f9092(($l5 + 156) & 0xFFFFFFFF, $l4);
$t228 = $l5 + 164; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$l2 = unpack('V', $__astroCompiler_M, $t228)[1];
$t229 = $l5 + 160; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l3 = unpack('V', $__astroCompiler_M, $t229)[1];
do {
$t230 = $l5 + 156; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l6 = unpack('V', $__astroCompiler_M, $t230)[1];
$t231 = ($l6 === 4294967294);
if ($t231) { break 1; }
$t232 = $l5 + 184; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 28; $t234 = unpack('P', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__st64($__astroCompiler_M, $t233, $t234);
$t235 = $l5 + 176; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
$t236 = $l0 + 20; $t237 = unpack('P', $__astroCompiler_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
__st64($__astroCompiler_M, $t236, $t237);
$t238 = $l5 + 168; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
$t239 = $l0 + 12; $t240 = unpack('P', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
__st64($__astroCompiler_M, $t239, $t240);
$t241 = $l0 + 8; $t242 = $l2; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l0 + 4; $t244 = $l3; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l0; $t246 = $l6; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
break 5;
} while (false);
$l7 = 9;
break 3;
} while (false);
C9153::f9153(($l5 + 156) & 0xFFFFFFFF, $l1, $l4);
$t247 = $l5 + 160; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l5 + 104; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l5 + 168; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l5 + 112; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l5 + 176; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$t254 = $l5 + 120; $t255 = unpack('V', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
do {
$t256 = $l5 + 156; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l3 = unpack('V', $__astroCompiler_M, $t256)[1];
$t257 = ($l3 === 4294967294);
if ($t257) { break 1; }
$t258 = $l5 + 188; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 32; $t260 = unpack('V', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l5 + 180; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 24; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l5 + 120; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$t265 = $l0 + 20; $t266 = unpack('V', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l5 + 112; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l0 + 12; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l5 + 104; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l0 + 4; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l0; $t274 = $l3; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
break 4;
} while (false);
$t275 = C7522::f7522(20);
$l3 = $t275;
$t276 = $l5 + 120; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$t277 = $l3 + 16; $t278 = unpack('V', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
$t279 = $l5 + 112; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
$t280 = $l3 + 8; $t281 = unpack('P', $__astroCompiler_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
__st64($__astroCompiler_M, $t280, $t281);
$t282 = $l5 + 104; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
$t283 = $l3; $t284 = unpack('P', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
__st64($__astroCompiler_M, $t283, $t284);
$l7 = 17;
break 2;
} while (false);
C9153::f9153(($l5 + 156) & 0xFFFFFFFF, $l1, $l4);
$t285 = $l5 + 160; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
$t286 = $l5 + 80; $t287 = unpack('P', $__astroCompiler_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
__st64($__astroCompiler_M, $t286, $t287);
$t288 = $l5 + 168; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
$t289 = $l5 + 88; $t290 = unpack('P', $__astroCompiler_M, $t288)[1]; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
__st64($__astroCompiler_M, $t289, $t290);
$t291 = $l5 + 176; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$t292 = $l5 + 96; $t293 = unpack('V', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$__astroCompiler_M[$t292] = chr($t293 & 255); $__astroCompiler_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroCompiler_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroCompiler_M[$t292 + 3] = chr(($t293 >> 24) & 255);
do {
$t294 = $l5 + 156; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l3 = unpack('V', $__astroCompiler_M, $t294)[1];
$t295 = ($l3 === 4294967294);
if ($t295) { break 1; }
$t296 = $l5 + 188; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$t297 = $l0 + 32; $t298 = unpack('V', $__astroCompiler_M, $t296)[1]; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l5 + 180; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
$t300 = $l0 + 24; $t301 = unpack('P', $__astroCompiler_M, $t299)[1]; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
__st64($__astroCompiler_M, $t300, $t301);
$t302 = $l5 + 96; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 20; $t304 = unpack('V', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l5 + 88; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 12; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l5 + 80; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l0 + 4; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l0; $t312 = $l3; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$__astroCompiler_M[$t311] = chr($t312 & 255); $__astroCompiler_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroCompiler_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroCompiler_M[$t311 + 3] = chr(($t312 >> 24) & 255);
break 3;
} while (false);
$t313 = C7522::f7522(20);
$l3 = $t313;
$t314 = $l5 + 96; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$t315 = $l3 + 16; $t316 = unpack('V', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$__astroCompiler_M[$t315] = chr($t316 & 255); $__astroCompiler_M[$t315 + 1] = chr(($t316 >> 8) & 255); $__astroCompiler_M[$t315 + 2] = chr(($t316 >> 16) & 255); $__astroCompiler_M[$t315 + 3] = chr(($t316 >> 24) & 255);
$t317 = $l5 + 88; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l3 + 8; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l5 + 80; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l3; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
$l7 = 16;
} while (false);
$t323 = $l0 + 12; $t324 = $l2; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$__astroCompiler_M[$t323] = chr($t324 & 255); $__astroCompiler_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroCompiler_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroCompiler_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$t325 = $l0 + 8; $t326 = $l3; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255); $__astroCompiler_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroCompiler_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroCompiler_M[$t325 + 3] = chr(($t326 >> 24) & 255);
$t327 = $l0 + 4; $t328 = $l7; if ($t327 < 0 || $t327 + 1 > $__astroCompiler_N) __oob($t327);
$__astroCompiler_M[$t327] = chr($t328 & 255);
$t329 = $l5 + 40; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
$t330 = $l0 + 16; $t331 = unpack('P', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
__st64($__astroCompiler_M, $t330, $t331);
$t332 = $l5 + 48; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$t333 = $l0 + 24; $t334 = unpack('V', $__astroCompiler_M, $t332)[1]; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$__astroCompiler_M[$t333] = chr($t334 & 255); $__astroCompiler_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroCompiler_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroCompiler_M[$t333 + 3] = chr(($t334 >> 24) & 255);
$t335 = $l0 + 28; $t336 = $l6; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255); $__astroCompiler_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroCompiler_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroCompiler_M[$t335 + 3] = chr(($t336 >> 24) & 255);
$t337 = $l0; $t338 = 4294967294; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$__astroCompiler_M[$t337] = chr($t338 & 255); $__astroCompiler_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroCompiler_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroCompiler_M[$t337 + 3] = chr(($t338 >> 24) & 255);
C305::f305(($l5 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
C305::f305(($l5 + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l5 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
