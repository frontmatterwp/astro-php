<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11086 {
public static function f11086($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
$l4 = 255;
$l5 = 255;
$l6 = 255;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l8 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l11 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 76) & 0xFFFFFFFF, $l1, 1207286, 9);
do {
$t5 = $l2 + 76; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 28; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 24; $t13 = $l10; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 20; $t15 = $l11; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 100; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 64; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 92; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 56; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 84; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 48; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 76; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l13 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 40; $t27 = $l13; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
C7422::f7422(($l2 + 40) & 0xFFFFFFFF);
$l3 = 1;
$t28 = ((($l13 & 0xFFFFFFFF)) === 4294967295);
if ($t28) { continue 1; }
do {
do {
do {
$t29 = (($l5 & 255) !== 255);
if ($t29) { break 1; }
$t30 = $l1 + 5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l8 = ord($__astroCompiler_M[$t30]);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l3 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l3 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
C11087::f11087(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
$t35 = $l2 + 76; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 4294967294);
if ($t36) { break 1; }
$t37 = $l1 + 5; $t38 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l8 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l8 + 28; $t41 = $l9; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l8 + 24; $t43 = $l10; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l8 + 20; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 36);
$t46 = $l2 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 4294967294);
if ($t47) { break 2; }
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
do {
$t48 = (($l4 & 255) !== 255);
if ($t48) { break 1; }
$t49 = $l1 + 5; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l8 = ord($__astroCompiler_M[$t49]);
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l9 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l3 + 24; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l3 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l3 = unpack('V', $__astroCompiler_M, $t53)[1];
C10933::f10933(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
$t54 = $l2 + 76; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 4294967294);
if ($t55) { break 1; }
$t56 = $l1 + 5; $t57 = $l8; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l8 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l8 + 28; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l8 + 24; $t62 = $l10; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l8 + 20; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 36);
do {
$t65 = $l2 + 40; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967294);
if ($t66) { break 1; }
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
$t67 = (($l7 & 1) === 0);
if ($t67) { break 3; }
$l3 = 0;
$l7 = 1;
break 13;
} while (false);
$t68 = $l2 + 45; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$l12 = ord($__astroCompiler_M[$t68]);
$t69 = $l2 + 44; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l4 = ord($__astroCompiler_M[$t69]);
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
$l3 = $l7;
continue 5;
} while (false);
$l3 = $l7 ^ 1;
break 11;
} while (false);
do {
$t70 = (($l5 & 255) === 255);
if ($t70) { break 1; }
$l3 = 1;
$l7 = 0;
break 11;
} while (false);
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t71 = $l2 + 36; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l8 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 32; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l9 = unpack('V', $__astroCompiler_M, $t72)[1];
C10468::f10468(($l2 + 76) & 0xFFFFFFFF, $l1);
$t73 = $l2 + 80; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
do {
$t74 = $l2 + 76; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l3 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = ($l3 === 4294967295);
if ($t75) { break 1; }
$t76 = $l2 + 92; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 20; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 84; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 12; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l2 + 100; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 28; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0 + 8; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 4; $t88 = $l3; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = 4294967295; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
break 12;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l1);
$t91 = $l2 + 24; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l2 + 28; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 19, unpack('V', $__astroCompiler_M, $t91)[1], unpack('V', $__astroCompiler_M, $t92)[1]);
$t93 = $l2 + 16; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l3 = unpack('V', $__astroCompiler_M, $t93)[1];
$l10 = ($l3) ? $l3 : 1198568;
$t94 = $l2 + 20; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t94)[1]) : 1;
$t95 = C716::f716($l10, $l3, 1207216, 12);
$t96 = $t95;
if ($t96) { break 2; }
$t97 = C716::f716($l10, $l3, 1207228, 12);
$t98 = $t97;
if ($t98) { break 4; }
$t99 = C716::f716($l10, $l3, 1207240, 11);
$t100 = $t99;
if ($t100) { break 5; }
$t101 = C716::f716($l10, $l3, 1216469, 19);
$t102 = $t101;
if ($t102) { break 6; }
$t103 = C716::f716($l10, $l3, 1216488, 18);
$t104 = $t103;
if ($t104) { break 7; }
$t105 = C716::f716($l10, $l3, 1216506, 18);
$t106 = $t105;
if ($t106) { break 8; }
$t107 = C716::f716($l10, $l3, 1216524, 15);
$t108 = $t107;
if ($t108) { break 9; }
do {
$t109 = C716::f716($l10, $l3, 1207275, 11);
$t110 = $t109;
if ($t110) { break 1; }
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, $l1);
$t111 = $l2 + 8; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$l13 = unpack('P', $__astroCompiler_M, $t111)[1];
$t112 = $l0 + 32; $t113 = $l8; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 28; $t115 = $l9; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 8; $t117 = $l13; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l0; $t119 = 12884901887; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
break 12;
} while (false);
$t120 = $l0 + 6; $t121 = 5; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255);
$t122 = $l0 + 4; $t123 = 256; if ($t122 < 0 || $t122 + 2 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255);
$t124 = $l0; $t125 = 4294967294; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 11;
} while (false);
$t126 = $l2 + 44; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$l5 = ord($__astroCompiler_M[$t126]);
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
$l3 = $l7;
$l6 = $l5;
continue 2;
} while (false);
break;
}
$t127 = $l0 + 6; $t128 = 1; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255);
$t129 = $l0 + 4; $t130 = 256; if ($t129 < 0 || $t129 + 2 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255);
$t131 = $l0; $t132 = 4294967294; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
break 8;
} while (false);
$t133 = $l0 + 6; $t134 = 2; if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255);
$t135 = $l0 + 4; $t136 = 256; if ($t135 < 0 || $t135 + 2 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255);
$t137 = $l0; $t138 = 4294967294; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 7;
} while (false);
$t139 = $l0; $t140 = 72903122774654974; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
break 6;
} while (false);
$t141 = $l0; $t142 = 144960716812582910; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
break 5;
} while (false);
$t143 = $l0; $t144 = 577306281040150526; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
break 4;
} while (false);
$t145 = $l0; $t146 = 145242191789293566; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
break 3;
} while (false);
$t147 = $l0; $t148 = 289357379865149438; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
break 2;
} while (false);
do {
do {
$l8 = ((($l4 & 255) === 255)) ? 0 : $l4;
$l9 = $l8 & 255;
$t149 = ($l9 < 2);
if ($t149) { break 1; }
$t150 = (($l3 & 1) === 0);
if ($t150) { break 2; }
} while (false);
$t151 = $l0 + 7; $t152 = $l12; if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
$t153 = $l0 + 6; $t154 = $l8; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255);
$t155 = $l0 + 4; $t156 = $l7; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255);
$t157 = $l0; $t158 = 4294967294; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l0 + 5; $t160 = ((($l6 & 255) === 255)) ? ((int)(($l9 === 6))) : $l6; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255);
break 2;
} while (false);
C7511::f7511($l2, $l1);
$t161 = $l2; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 28; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l0; $t165 = 26; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
