<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C682 {
public static function f682($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 1136) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 1048; $t1 = 0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l2 + 916; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 1064; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 1060; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 1056; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l5 = __mul32($l3, 28);
$t13 = $l2 + 1068; $t14 = ($l4 + $l5) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l2 + 924) & 0xFFFFFFFF;
$l7 = ($l2 + 24) & 0xFFFFFFFF;
$l1 = (($l2 + 1100) & 0xFFFFFFFF) | 1;
$l8 = ($l2 + 1048) & 0xFFFFFFFF;
$l9 = ($l2 + 920) & 0xFFFFFFFF;
$l10 = ($l2 + 916) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l5 === 0);
if ($t15) { break 2; }
$l11 = ($l4 + 28) & 0xFFFFFFFF;
$t16 = $l2 + 1060; $t17 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
$t19 = ($l3 === 255);
if ($t19) { break 2; }
$t20 = $l2 + 1100; $t21 = $l3; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t22 = $l4 + 23; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 23; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 16; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 16; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 8; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l4; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l1; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
do {
do {
$t34 = ($l3 !== 30);
if ($t34) { break 1; }
$t35 = $l2 + 1101; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l3 = ord($__astroCompiler_M[$t35]);
$t36 = $l2 + 1052; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l12 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
do {
$t37 = $l2 + 1048; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l4 > 16);
if ($t38) { break 1; }
$l13 = $l8;
$l14 = $l9;
do {
$t39 = ($l4 !== 16);
if ($t39) { break 1; }
C10844::f10844($l9);
$t40 = $l2 + 924; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 920; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l14 = unpack('V', $__astroCompiler_M, $t41)[1];
$l13 = $l6;
} while (false);
$l4 = ($l14 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t42 = $l4 + 4; $t43 = $l12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4; $t45 = $l3; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l13; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l13; $t48 = ((unpack('V', $__astroCompiler_M, $t46)[1]) + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
do {
$t49 = $l2 + 924; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l13 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = ($l13 !== $l4);
if ($t50) { break 1; }
C10844::f10844($l9);
$t51 = $l2 + 924; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l13 = unpack('V', $__astroCompiler_M, $t51)[1];
} while (false);
$t52 = $l2 + 920; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = ((unpack('V', $__astroCompiler_M, $t52)[1]) + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t53 = $l4 + 4; $t54 = $l12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4; $t56 = $l3; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l2 + 924; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 924; $t59 = ((unpack('V', $__astroCompiler_M, $t57)[1]) + 1) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$t60 = $l2 + 1052; $t61 = 0; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C182::f182(($l2 + 1100) & 0xFFFFFFFF);
break 2;
} while (false);
$t62 = $l4 + 23; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l2 + 1095; $t64 = unpack('V', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 16; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l2 + 1088; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l4 + 8; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 1080; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l4; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 1072; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
do {
do {
$t74 = $l2 + 916; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l4 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = ($l4 > 32);
if ($t75) { break 1; }
$l13 = ($l2 + 20) & 0xFFFFFFFF;
$l12 = $l10;
do {
$t76 = ($l4 !== 32);
if ($t76) { break 1; }
C10815::f10815(($l2 + 20) & 0xFFFFFFFF);
$t77 = $l2 + 24; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l4 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l2 + 20; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l13 = unpack('V', $__astroCompiler_M, $t78)[1];
$l12 = $l7;
} while (false);
$l4 = ($l13 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t79 = $l2 + 1072; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l4 + 1; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l4; $t83 = $l3; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
$t84 = $l2 + 1080; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l4 + 9; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l2 + 1088; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l4 + 17; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l2 + 1095; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l4 + 24; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l12; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l12; $t95 = ((unpack('V', $__astroCompiler_M, $t93)[1]) + 1) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 2;
} while (false);
do {
$t96 = $l2 + 24; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l12 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = ($l12 !== $l4);
if ($t97) { break 1; }
C10815::f10815(($l2 + 20) & 0xFFFFFFFF);
$t98 = $l2 + 24; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l12 = unpack('V', $__astroCompiler_M, $t98)[1];
} while (false);
$t99 = $l2 + 20; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l4 = ((unpack('V', $__astroCompiler_M, $t99)[1]) + (__mul32($l12, 28))) & 0xFFFFFFFF;
$t100 = $l2 + 1072; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l4 + 1; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l4; $t104 = $l3; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = $l2 + 1080; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l4 + 9; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l2 + 1088; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l4 + 17; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l2 + 1095; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l4 + 24; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 24; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l2 + 24; $t116 = ((unpack('V', $__astroCompiler_M, $t114)[1]) + 1) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
} while (false);
$t117 = $l2 + 1052; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l2 + 1052; $t119 = ((unpack('V', $__astroCompiler_M, $t117)[1]) + 1) & 0xFFFFFFFF; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
} while (false);
$l5 = ($l5 + 4294967268) & 0xFFFFFFFF;
$l4 = $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10078::f10078(($l2 + 1056) & 0xFFFFFFFF);
C1001::f1001(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t120 = $l2 + 8; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l4 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l2 + 12; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = C9208::f9208($l4, ($l4 + (__mul32((unpack('V', $__astroCompiler_M, $t121)[1]), 28))) & 0xFFFFFFFF);
$l1 = $t122;
C1001::f1001($l2, ($l2 + 20) & 0xFFFFFFFF);
$t123 = $l2 + 4; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l4 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l2; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l3 = unpack('V', $__astroCompiler_M, $t124)[1];
C10817::f10817(($l2 + 20) & 0xFFFFFFFF, 0);
$t125 = $l2 + 1052; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
C7406::f7406(($l2 + 1100) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroCompiler_M, $t125)[1]);
$t126 = $l2 + 1108; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l4 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l2 + 1112; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l3 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l2 + 1100; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$l15 = unpack('P', $__astroCompiler_M, $t128)[1];
C9110::f9110(($l2 + 1116) & 0xFFFFFFFF, $l9);
$t129 = $l2 + 1108; $t130 = $l15; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l2 + 1104; $t132 = ($l4 + (__mul32($l3, 28))) & 0xFFFFFFFF; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l2 + 1100; $t134 = $l4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C10953::f10953(($l2 + 1056) & 0xFFFFFFFF, ($l2 + 1100) & 0xFFFFFFFF);
$t135 = $l2 + 1056; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$l15 = unpack('P', $__astroCompiler_M, $t135)[1];
$t136 = $l2 + 1075; $t137 = $l15; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l2 + 1064; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l4 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = $l2 + 1083; $t140 = $l4; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 8; $t142 = $l4; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l0; $t144 = $l15; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l0 + 16; $t146 = 0; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255);
$t147 = $l0 + 12; $t148 = $l1; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
C9509::f9509(($l2 + 20) & 0xFFFFFFFF);
C9510::f9510($l9);
$__astroCompiler_G0 = ($l2 + 1136) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
