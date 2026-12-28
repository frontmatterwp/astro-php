<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C643 {
public static function f643($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l23 = 0;
$l24 = 0;
$l6 = ($__astroCompiler_G0 - 272) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = ((($l6 + 156) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l8 = ((($l6 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l10 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$l11 = $l10;
$t2 = ($l11 === $l9);
if ($t2) { break 1; }
$l10 = ($l11 + 28) & 0xFFFFFFFF;
$t3 = $l1 + 4; $t4 = $l10; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l11; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l22 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = $l6 + 56; $t7 = $l22; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l11 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l6 + 80; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l11 + 16; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l6 + 72; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l11 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l6 + 64; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
do {
do {
$t17 = (((($l22 & 0xFFFFFFFF)) & 255) !== 48);
if ($t17) { break 1; }
$t18 = $l6 + 60; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (__s32((unpack('V', $__astroCompiler_M, $t18)[1])) > __s32(4294967295));
if ($t19) { break 2; }
} while (false);
$t20 = C683::f683(28);
$l11 = $t20;
$t21 = $l6 + 80; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l6 + 120; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l6 + 72; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l6 + 112; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l6 + 64; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 104; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l6 + 56; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l6 + 96; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
C685::f685(($l6 + 156) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF);
$t33 = $l6 + 180; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l11 + 24; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 172; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l11 + 16; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l6 + 164; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l11 + 8; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l6 + 156; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l11; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l6 + 52; $t46 = 1; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6 + 48; $t48 = $l11; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 8;
} while (false);
$t49 = $l6 + 72; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l11 = unpack('V', $__astroCompiler_M, $t49)[1];
do {
$t50 = $l6 + 76; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l12 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l12 !== 4294967295);
if ($t51) { break 1; }
$t52 = $l11 + 8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l12 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l11 + 4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l11 = unpack('V', $__astroCompiler_M, $t53)[1];
} while (false);
do {
$t54 = C686::f686($l11, $l12);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = C683::f683(28);
$l11 = $t56;
$t57 = $l6 + 56; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$l22 = unpack('P', $__astroCompiler_M, $t57)[1];
$t58 = $l6 + 64; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$l23 = unpack('P', $__astroCompiler_M, $t58)[1];
$t59 = $l6 + 72; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l24 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l6 + 80; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l11 + 24; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l11 + 16; $t64 = $l24; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l11 + 8; $t66 = $l23; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l11; $t68 = $l22; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l6 + 52; $t70 = 1; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l6 + 48; $t72 = $l11; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 8;
} while (false);
C687::f687(($l6 + 84) & 0xFFFFFFFF, $l8);
$t73 = $l6 + 88; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l6 + 92; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C7170::f7170(($l6 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t73)[1], unpack('V', $__astroCompiler_M, $t74)[1]);
$t75 = $l6 + 36; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l13 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = ($l13 === 0);
if ($t76) { break 5; }
$t77 = $l6 + 32; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l14 = unpack('V', $__astroCompiler_M, $t77)[1];
C688::f688(($l6 + 96) & 0xFFFFFFFF);
C689::f689(($l6 + 156) & 0xFFFFFFFF, $l14, $l13, ($l6 + 96) & 0xFFFFFFFF);
$t78 = $l6 + 156; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = ((unpack('V', $__astroCompiler_M, $t78)[1]) !== 4294967294);
if ($t79) { break 3; }
$t80 = $l7 + 16; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l6 + 208; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l7 + 8; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$l22 = unpack('P', $__astroCompiler_M, $t83)[1];
$t84 = $l6 + 200; $t85 = $l22; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l7; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$l23 = unpack('P', $__astroCompiler_M, $t86)[1];
$t87 = $l6 + 192; $t88 = $l23; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$l11 = ($l23 & 0xFFFFFFFF);
$t89 = (((($l11 > 1)) ? (($l22 & 0xFFFFFFFF)) : $l11) === 0);
if ($t89) { break 2; }
$t90 = $l7 + 16; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l6 + 232; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l7 + 8; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l6 + 224; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l7; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l6 + 216; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
C11253::f11253(($l6 + 240) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
C690::f690(($l6 + 216) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF);
$t99 = $l6 + 220; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$l22 = unpack('P', $__astroCompiler_M, $t99)[1];
$l23 = __shru64($l22, 32);
$t100 = $l6 + 216; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l11 = unpack('V', $__astroCompiler_M, $t100)[1];
do {
$t101 = $l6 + 156; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = ((unpack('V', $__astroCompiler_M, $t101)[1]) === 4294967294);
if ($t102) { break 1; }
C271::f271(($l6 + 156) & 0xFFFFFFFF);
} while (false);
$l15 = ($l23 & 0xFFFFFFFF);
$l16 = ($l22 & 0xFFFFFFFF);
break 6;
} while (false);
$t103 = $l0 + 4; $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l0; $t106 = $l2; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 272) & 0xFFFFFFFF;
return;
} while (false);
C7423::f7423(($l6 + 192) & 0xFFFFFFFF);
$t107 = $l6 + 156; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = ((unpack('V', $__astroCompiler_M, $t107)[1]) === 4294967294);
if ($t108) { break 2; }
} while (false);
C271::f271(($l6 + 156) & 0xFFFFFFFF);
} while (false);
$l17 = 0;
$t109 = $l6 + 248; $t110 = 0; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l6 + 240; $t112 = 17179869184; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l6 + 164; $t114 = 0; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l6 + 156; $t116 = $l14; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l6 + 160; $t118 = ($l14 + $l13) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$l18 = 4294967295;
$l11 = 0;
$l19 = 0;
$l20 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C85::f85(($l6 + 24) & 0xFFFFFFFF, ($l6 + 156) & 0xFFFFFFFF);
$t119 = $l6 + 28; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l12 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = ($l12 === 4294967295);
if ($t120) { break 2; }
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
$t121 = $l11 & 1;
if ($t121) { break 1; }
$t122 = ($l18 === 4294967295);
if ($t122) { break 2; }
$t123 = ($l12 !== 92);
if ($t123) { break 3; }
} while (false);
$l11 = $l11 ^ 1;
continue 10;
} while (false);
$t124 = $l6 + 24; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l21 = unpack('V', $__astroCompiler_M, $t124)[1];
$l11 = 0;
$l18 = 4294967295;
do {
$t125 = ($l12 + 4294967262) & 0xFFFFFFFF;
if ($t125 === 0) { break 4; } elseif ($t125 === 1) { continue 10; } elseif ($t125 === 2) { continue 10; } elseif ($t125 === 3) { continue 10; } elseif ($t125 === 4) { continue 10; } elseif ($t125 === 5) { break 4; } elseif ($t125 === 6) { break 5; } elseif ($t125 === 7) { break 6; } elseif ($t125 === 8) { continue 10; } elseif ($t125 === 9) { continue 10; } elseif ($t125 === 10) { break 9; } else { break 1; }
} while (false);
$l18 = 4294967295;
$t126 = ($l12 + 4294967205) & 0xFFFFFFFF;
if ($t126 === 0) { break 6; } elseif ($t126 === 1) { break 2; } elseif ($t126 === 2) { break 7; } else { continue 9; }
} while (false);
$l18 = (($l12 === $l18)) ? 4294967295 : $l18;
$l11 = 0;
continue 8;
} while (false);
$l11 = 1;
$l18 = 4294967295;
continue 7;
} while (false);
$l18 = $l12;
continue 6;
} while (false);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l18 = 4294967295;
continue 5;
} while (false);
$l18 = 4294967295;
$l19 = ($l19 + 4294967295) & 0xFFFFFFFF;
continue 4;
} while (false);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l18 = 4294967295;
continue 3;
} while (false);
$l18 = 4294967295;
$l17 = ($l17 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
$l18 = 4294967295;
$t127 = $l19 | $l17;
if ($t127) { continue 1; }
C691::f691(($l6 + 16) & 0xFFFFFFFF, $l14, $l13, $l20, $l21, 1087940);
$t128 = $l6 + 16; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = $l6 + 20; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
C692::f692(($l6 + 240) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t128)[1], unpack('V', $__astroCompiler_M, $t129)[1]);
$l20 = ($l21 + 1) & 0xFFFFFFFF;
$l11 = 0;
$l18 = 4294967295;
$l17 = 0;
$l19 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C665::f665(($l6 + 8) & 0xFFFFFFFF, $l20, $l14, $l13, 1087924);
$t130 = $l6 + 8; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = $l6 + 12; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
C692::f692(($l6 + 240) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t130)[1], unpack('V', $__astroCompiler_M, $t131)[1]);
$t132 = $l6 + 240; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l12 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l6 + 244; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l11 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l6 + 248; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = $l6 + 168; $t136 = ($l11 + (((unpack('V', $__astroCompiler_M, $t134)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l6 + 164; $t138 = $l12; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l6 + 160; $t140 = $l11; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l6 + 156; $t142 = $l11; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
C693::f693(($l6 + 240) & 0xFFFFFFFF, ($l6 + 156) & 0xFFFFFFFF);
do {
$t143 = $l6 + 248; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = ((unpack('V', $__astroCompiler_M, $t143)[1]) === 0);
if ($t144) { break 1; }
$t145 = $l6 + 244; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$l22 = unpack('P', $__astroCompiler_M, $t145)[1];
$l15 = ((__shru64($l22, 32)) & 0xFFFFFFFF);
$l16 = ($l22 & 0xFFFFFFFF);
$t146 = $l6 + 240; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l11 = unpack('V', $__astroCompiler_M, $t146)[1];
break 3;
} while (false);
C288::f288(($l6 + 240) & 0xFFFFFFFF);
} while (false);
$l11 = 4294967295;
} while (false);
C20::f20(($l6 + 84) & 0xFFFFFFFF);
do {
$t147 = ($l11 === 4294967295);
if ($t147) { break 1; }
$t148 = $l6 + 104; $t149 = $l11; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l6 + 100; $t151 = $l16; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l6 + 96; $t153 = $l16; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l6 + 108; $t155 = ($l16 + (__mul32($l15, 20))) & 0xFFFFFFFF; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
C694::f694(($l6 + 44) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF);
C182::f182(($l6 + 56) & 0xFFFFFFFF);
break 3;
} while (false);
$t156 = C683::f683(28);
$l11 = $t156;
$t157 = $l6 + 80; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$t158 = $l6 + 120; $t159 = unpack('V', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l6 + 72; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l6 + 112; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l6 + 64; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l6 + 104; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l6 + 56; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l6 + 96; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
C684::f684(($l6 + 156) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF);
$t169 = $l6 + 180; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = $l11 + 24; $t171 = unpack('V', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l6 + 172; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l11 + 16; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l6 + 164; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l11 + 8; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l6 + 156; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l11; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l6 + 52; $t182 = 1; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l6 + 48; $t184 = $l11; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
} while (false);
$t185 = $l6 + 44; $t186 = 1; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
} while (false);
$t187 = $l6 + 52; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = $l3 + 8; $t189 = unpack('V', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l6 + 44; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l3; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
