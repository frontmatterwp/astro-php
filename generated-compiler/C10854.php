<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10854 {
public static function f10854($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 352) & 0xFFFFFFFF;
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
C10850::f10850(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967294);
if ($t6) { break 1; }
$l4 = ((($l2 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
$t7 = $l2 + 72; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 255);
if ($t8) { break 1; }
$t9 = $l1 + 5; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 28; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 20; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 48; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 40; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = C10852::f10852($l4);
$l5 = $t24 & 255;
C10853::f10853(($l2 + 216) & 0xFFFFFFFF, $l1, $l5);
$t25 = $l2 + 216; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
__copy($__astroCompiler_M, ($l2 + 136) & 0xFFFFFFFF, ((($l2 + 216) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t26 = ($l3 !== 4294967294);
if ($t26) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t27 = $l0; $t28 = 4294967294; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 11;
} while (false);
$t29 = $l2 + 256; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
__copy($__astroCompiler_M, ($l2 + 96) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t30 = $l2 + 132; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 92; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C10851::f10851(($l2 + 216) & 0xFFFFFFFF, $l1, 0);
$t34 = $l2 + 220; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l3 = ord($__astroCompiler_M[$t34]);
do {
$t35 = $l2 + 216; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l6 === 4294967294);
if ($t36) { break 1; }
$t37 = $l2 + 244; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 32; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 237; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 25; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2 + 229; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 17; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 221; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 9; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0 + 8; $t50 = $l3; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l0 + 4; $t52 = $l6; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l0; $t54 = 4294967294; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 10;
} while (false);
C10850::f10850(($l2 + 216) & 0xFFFFFFFF, $l1);
$t55 = $l2 + 220; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 136; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l2 + 228; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l2 + 144; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
do {
$t61 = $l2 + 216; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l6 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = ($l6 === 4294967294);
if ($t62) { break 1; }
$t63 = $l2 + 244; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 32; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l2 + 236; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 24; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l2 + 144; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 16; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l2 + 136; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 8; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l0 + 4; $t76 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = 4294967294; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 10;
} while (false);
$t79 = $l2 + 144; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l2 + 224; $t81 = unpack('V', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 136; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l2 + 216; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
C9487::f9487(($l2 + 216) & 0xFFFFFFFF);
do {
do {
$t85 = ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 183) === 0);
if ($t85) { break 1; }
$t86 = ($l5 === 7);
if ($t86) { break 2; }
$t87 = $l2 + 92; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l6 = unpack('V', $__astroCompiler_M, $t87)[1];
$l6 = ((__s32($l6) > __s32(5))) ? (($l6 + 4294967290) & 0xFFFFFFFF) : 7;
$t88 = ($l6 === 7);
if ($t88) { break 2; }
$t89 = ($l5 === $l6);
if ($t89) { break 2; }
} while (false);
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t90 = $l2 + 16; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 32; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l0; $t94 = 120259084286; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
break 10;
} while (false);
$t95 = $l1 + 5; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l7 = ord($__astroCompiler_M[$t95]);
$t96 = $l1; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l6 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l6 + 28; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l8 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = $l6 + 24; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l9 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l6 + 20; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l6 = unpack('V', $__astroCompiler_M, $t99)[1];
C10851::f10851(($l2 + 316) & 0xFFFFFFFF, $l1, 0);
do {
$t100 = $l2 + 316; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = ((unpack('V', $__astroCompiler_M, $t100)[1]) === 4294967294);
if ($t101) { break 1; }
$t102 = $l1 + 5; $t103 = $l7; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l1; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l7 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l7 + 28; $t106 = $l8; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l7 + 24; $t108 = $l9; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l7 + 20; $t110 = $l6; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
} while (false);
do {
do {
$t111 = $l2 + 316; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = ((unpack('V', $__astroCompiler_M, $t111)[1]) === 4294967294);
if ($t112) { break 1; }
$t113 = ($l3 === 255);
if ($t113) { break 6; }
$t114 = $l2 + 216; $t115 = $l3; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
$t116 = C730::f730(($l2 + 216) & 0xFFFFFFFF);
$l1 = $t116;
$t117 = $l4 + 8; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 56; $t119 = unpack('V', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l4; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 48; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 44);
$t123 = $l0 + 60; $t124 = $l1 & 255; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255);
$t125 = $l0; $t126 = 15; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
break 2;
} while (false);
$t127 = ($l3 === 255);
if ($t127) { break 6; }
$t128 = $l2 + 320; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$l6 = ord($__astroCompiler_M[$t128]);
$t129 = (($l6 & 255) === 255);
if ($t129) { break 7; }
do {
do {
do {
do {
do {
$t130 = $l3;
if ($t130 === 0) { break 13; } elseif ($t130 === 1) { break 4; } elseif ($t130 === 2) { break 1; } elseif ($t130 === 3) { break 2; } elseif ($t130 === 4) { break 3; } else { break 13; }
} while (false);
$t131 = (((($l6 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t131) { break 12; }
break 4;
} while (false);
$t132 = (($l6 & 255) <= 2);
if ($t132) { break 11; }
break 3;
} while (false);
$t133 = (($l6 & 255) > 2);
if ($t133) { break 2; }
break 10;
} while (false);
$t134 = (((($l6 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t134) { break 9; }
} while (false);
C10853::f10853(($l2 + 216) & 0xFFFFFFFF, $l1, $l5);
$t135 = $l2 + 216; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l7 = unpack('V', $__astroCompiler_M, $t135)[1];
__copy($__astroCompiler_M, ($l2 + 180) & 0xFFFFFFFF, ((($l2 + 216) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t136 = ($l7 !== 4294967294);
if ($t136) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, 36);
$t137 = $l0; $t138 = 4294967294; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 10;
} while (false);
$t139 = $l2 + 256; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
__copy($__astroCompiler_M, ((($l2 + 136) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, 36);
$t140 = $l2 + 176; $t141 = $l8; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l2 + 136; $t143 = $l7; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
do {
$t144 = ($l5 === 7);
if ($t144) { break 1; }
$l7 = ((__s32($l7) > __s32(5))) ? (($l7 + 4294967290) & 0xFFFFFFFF) : 7;
$t145 = ($l7 === 7);
if ($t145) { break 1; }
$t146 = ($l5 === $l7);
if ($t146) { break 1; }
C7511::f7511($l2, $l1);
$t147 = $l2; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 32; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l0; $t151 = 120259084286; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
C9377::f9377(($l2 + 136) & 0xFFFFFFFF);
break 10;
} while (false);
$t152 = $l4 + 8; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = $l2 + 312; $t154 = unpack('V', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l4; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l2 + 304; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
__copy($__astroCompiler_M, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 44);
__copy($__astroCompiler_M, ((($l2 + 216) & 0xFFFFFFFF) + 44) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 44);
__copy($__astroCompiler_M, $l0, ($l2 + 216) & 0xFFFFFFFF, 100);
$t158 = $l0 + 101; $t159 = $l6; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255);
$t160 = $l0 + 100; $t161 = $l3; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
} while (false);
C7435::f7435(($l2 + 316) & 0xFFFFFFFF);
break 11;
} while (false);
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 24; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 32; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l0; $t166 = 120259084286; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
C9487::f9487($l4);
break 10;
} while (false);
C9486::f9486(($l2 + 56) & 0xFFFFFFFF);
$t167 = C7580::f7580($l1);
$t168 = ($t167 === 0);
if ($t168) { continue 1; }
break;
}
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t169 = $l2 + 32; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 32; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l0; $t173 = 120259084286; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
break 8;
} while (false);
C11809::f11809(1215332);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1215300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1215316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t174 = $l2 + 8; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 32; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l0; $t178 = 120259084286; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
C9487::f9487(($l2 + 40) & 0xFFFFFFFF);
C7435::f7435(($l2 + 316) & 0xFFFFFFFF);
break 3;
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
} while (false);
C9487::f9487(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 352) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
