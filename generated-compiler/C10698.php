<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10698 {
public static function f10698($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 24; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 48; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l3 = ((($l2 + 104) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ((($l2 + 64) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 2;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = (int)((($l6 & 255) === 2));
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = $l1 + 5; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l8 = ord($__astroCompiler_M[$t4]);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l9 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l9 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l11 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l9 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('V', $__astroCompiler_M, $t8)[1];
C9176::f9176(($l2 + 104) & 0xFFFFFFFF, $l1, 1204436, 4);
do {
$t9 = $l2 + 104; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 4294967295);
if ($t10) { break 1; }
$t11 = $l1 + 5; $t12 = $l8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l9 + 28; $t15 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l9 + 24; $t17 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l9 + 20; $t19 = $l12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
$t20 = $l2 + 128; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 88; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l2 + 120; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 80; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l2 + 112; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 72; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l2 + 104; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l13 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l2 + 64; $t31 = $l13; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C7422::f7422(($l2 + 64) & 0xFFFFFFFF);
do {
$t32 = ((($l13 & 0xFFFFFFFF)) === 4294967295);
if ($t32) { break 1; }
do {
$t33 = $l2 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('V', $__astroCompiler_M, $t33)[1]) !== 4294967295);
if ($t34) { break 1; }
C9093::f9093(($l2 + 104) & 0xFFFFFFFF, $l1);
do {
$t35 = $l2 + 104; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) !== 4294967294);
if ($t36) { break 1; }
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 80; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 72; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 64; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
C9273::f9273(($l2 + 24) & 0xFFFFFFFF);
$t46 = $l2 + 80; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 40; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 72; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 32; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 64; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 24; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 104; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = ((unpack('V', $__astroCompiler_M, $t55)[1]) === 4294967294);
if ($t56) { continue 4; }
C9474::f9474(($l2 + 104) & 0xFFFFFFFF);
continue 4;
} while (false);
C9474::f9474(($l2 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t57 = ($l7 === 0);
if ($t57) { break 1; }
$t58 = $l1 + 5; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l8 = ord($__astroCompiler_M[$t58]);
$t59 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l9 + 28; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l10 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l9 + 24; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l11 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l9 + 20; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('V', $__astroCompiler_M, $t62)[1];
C10697::f10697(($l2 + 104) & 0xFFFFFFFF, $l1);
do {
$t63 = $l2 + 104; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = ((unpack('V', $__astroCompiler_M, $t63)[1]) === 4294967294);
if ($t64) { break 1; }
$t65 = $l1 + 5; $t66 = $l8; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l8 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l8 + 28; $t69 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l8 + 24; $t71 = $l11; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l8 + 20; $t73 = $l9; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 64) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 36);
$t74 = $l2 + 64; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 4294967294);
if ($t75) { break 4; }
C7435::f7435(($l2 + 64) & 0xFFFFFFFF);
} while (false);
do {
$t76 = $l2 + 48; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ((unpack('V', $__astroCompiler_M, $t76)[1]) !== 4294967295);
if ($t77) { break 1; }
$t78 = $l1 + 5; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l8 = ord($__astroCompiler_M[$t78]);
$t79 = $l1; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l9 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l9 + 28; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l10 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l9 + 24; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l11 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l9 + 20; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l9 = unpack('V', $__astroCompiler_M, $t82)[1];
C10696::f10696(($l2 + 104) & 0xFFFFFFFF, $l1);
do {
$t83 = $l2 + 104; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = ((unpack('V', $__astroCompiler_M, $t83)[1]) === 4294967294);
if ($t84) { break 1; }
$t85 = $l1 + 5; $t86 = $l8; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
$t87 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l8 + 28; $t89 = $l10; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l8 + 24; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l8 + 20; $t93 = $l9; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 64) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 36);
do {
$t94 = $l2 + 64; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = ((unpack('V', $__astroCompiler_M, $t94)[1]) !== 4294967294);
if ($t95) { break 1; }
$t96 = $l4 + 8; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l2 + 112; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l4; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l2 + 104; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
C9301::f9301(($l2 + 48) & 0xFFFFFFFF);
$t102 = $l2 + 112; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l2 + 56; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l2 + 104; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l2 + 48; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l2 + 64; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = ((unpack('V', $__astroCompiler_M, $t108)[1]) === 4294967294);
if ($t109) { continue 4; }
C9428::f9428(($l2 + 64) & 0xFFFFFFFF);
continue 4;
} while (false);
C9428::f9428(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$t110 = $l2 + 40; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l2 + 120; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l2 + 32; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l2 + 112; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l2 + 24; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$l13 = unpack('P', $__astroCompiler_M, $t116)[1];
$t117 = $l2 + 104; $t118 = $l13; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l2 + 48; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l2 + 128; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l2 + 56; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l2 + 136; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l2 + 124; $t126 = $l5; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$l9 = ($l13 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t127 = $l5;
if ($t127 === 0) { break 2; } elseif ($t127 === 1) { break 3; } elseif ($t127 === 2) { break 1; } else { break 2; }
} while (false);
$t128 = ($l9 !== 4294967295);
if ($t128) { break 3; }
$t129 = $l2 + 128; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = ((unpack('V', $__astroCompiler_M, $t129)[1]) !== 4294967295);
if ($t130) { break 3; }
break 9;
} while (false);
$t131 = $l2 + 128; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l1 = unpack('V', $__astroCompiler_M, $t131)[1];
do {
do {
$t132 = ($l9 !== 4294967295);
if ($t132) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t133 = $l2 + 36; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l2 + 152; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l2 + 28; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l2 + 144; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
} while (false);
do {
do {
$t139 = ($l1 !== 4294967295);
if ($t139) { break 1; }
$l8 = 37;
$l1 = 2147483648;
break 2;
} while (false);
$t140 = $l2 + 132; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$l8 = ord($__astroCompiler_M[$t140]);
$l10 = ($l2 + 53) & 0xFFFFFFFF;
$t141 = $l10 + 7; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$t142 = $l2 + 167; $t143 = unpack('V', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l10; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
$t145 = $l2 + 160; $t146 = unpack('P', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
} while (false);
$t147 = $l0; $t148 = $l9; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l2 + 144; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 4; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l2 + 152; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 12; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l0 + 24; $t156 = $l8; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255);
$t157 = $l0 + 20; $t158 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l2 + 160; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 25; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l2 + 167; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 32; $t164 = unpack('V', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0 + 36; $t166 = (int)((($l6 & 255) !== 0)); if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
break 12;
} while (false);
$t167 = $l2 + 128; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l8 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = ($l9 === 4294967295);
if ($t168) { break 2; }
$t169 = ($l8 === 4294967295);
if ($t169) { break 3; }
} while (false);
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t170 = $l2 + 16; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 32; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l0; $t174 = 146028888063; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$l1 = 1;
$t175 = ($l9 === 4294967295);
if ($t175) { break 9; }
C8996::f8996(($l2 + 104) & 0xFFFFFFFF);
break 9;
} while (false);
$t176 = ($l8 === 4294967295);
if ($t176) { break 5; }
$t177 = $l2 + 56; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 28; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l2 + 48; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 20; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$l1 = 0;
$t183 = $l0; $t184 = 0; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
break 7;
} while (false);
$t185 = $l2 + 40; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 16; $t187 = unpack('V', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l2 + 32; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 8; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l2 + 24; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l0 + 20; $t195 = 2147483650; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l0 + 36; $t197 = (int)((($l6 & 255) !== 0)); if ($t196 < 0 || $t196 + 1 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255);
$l1 = 1;
break 7;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t198 = ($l5 !== 3);
if ($t198) { continue 1; }
break;
}
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t199 = $l2 + 8; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 32; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l0; $t203 = 146028888063; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
C9301::f9301(($l2 + 48) & 0xFFFFFFFF);
C9273::f9273(($l2 + 24) & 0xFFFFFFFF);
break 6;
} while (false);
$t204 = $l2 + 68; if ($t204 < 0 || $t204 + 1 > $__astroCompiler_N) __oob($t204);
$l6 = ord($__astroCompiler_M[$t204]);
C7435::f7435(($l2 + 64) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t205 = $l0 + 20; $t206 = 2147483650; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l0; $t208 = 0; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$l1 = 1;
} while (false);
$t209 = $l0 + 36; $t210 = (int)((($l6 & 255) !== 0)); if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255);
} while (false);
$t211 = ($l1 === 0);
if ($t211) { break 1; }
$t212 = $l2 + 128; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$t213 = ((unpack('V', $__astroCompiler_M, $t212)[1]) === 4294967295);
if ($t213) { break 1; }
C9302::f9302(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
