<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3321 {
public static function f3321($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$t0 = $l3 + 72; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 64; $t3 = 17179869184; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l3 + 76; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C5931::f5931(($l3 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t6 = $l3 + 56; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 60; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = ($l5 + (((unpack('V', $__astroCompiler_M, $t7)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$l7 = $l5;
$t8 = ($l7 === $l6);
if ($t8) { break 1; }
do {
do {
$t9 = $l7; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 4; } elseif ($t10 === 3) { break 4; } elseif ($t10 === 4) { break 2; } else { break 1; }
} while (false);
$l5 = ($l7 + 8) & 0xFFFFFFFF;
$l4 = 1;
continue 8;
} while (false);
$l5 = ($l7 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
$t11 = (($l4 & 1) === 0);
if ($t11) { break 2; }
$l8 = ($l2 + 224) & 0xFFFFFFFF;
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l6 === 0);
if ($t14) { break 3; }
do {
$t15 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 1; }
$l9 = ($l5 + 4) & 0xFFFFFFFF;
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$l10 = ($l7 + 8) & 0xFFFFFFFF;
$t18 = C2645::f2645($l7);
$l1 = $t18;
do {
do {
$t19 = $l7 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 1);
if ($t20) { break 1; }
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, $l10);
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 7; }
$t23 = $l3 + 24; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l4 === 0);
if ($t24) { break 7; }
$t25 = $l4; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 6);
if ($t26) { break 1; }
$t27 = $l4 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 352; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t27)[1]) + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t28)[1]);
$t29 = $l3 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l11 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 84; $t31 = $l11; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 8; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l12 = ord($__astroCompiler_M[$t32]);
$t33 = $l3 + 80; $t34 = $l12; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
C3438::f3438($l8, $l1, ($l3 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = C2647::f2647($l8, $l1);
$t36 = $t35; $t37 = 13; if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255);
$t38 = $l10 + 8; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$l16 = unpack('P', $__astroCompiler_M, $t38)[1];
$t39 = $l10; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$l17 = unpack('P', $__astroCompiler_M, $t39)[1];
$t40 = $l7 + 8; $t41 = 4; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l2 + 352; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l7 + 20; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l7 + 16; $t46 = 0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 80; $t48 = $l17; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 88; $t50 = $l16; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l7 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C2648::f2648(($l3 + 16) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t51)[1], unpack('V', $__astroCompiler_M, $t52)[1], $l2);
$t53 = $l3 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l11 = unpack('V', $__astroCompiler_M, $t53)[1];
$l12 = 15;
} while (false);
do {
do {
$t54 = $l3 + 76; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = ord($__astroCompiler_M[$t54]);
if ($t55) { break 1; }
$l1 = 1;
$t56 = $l3 + 76; $t57 = 1; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$l4 = 1099716;
break 2;
} while (false);
C3005::f3005($l3, ($l3 + 64) & 0xFFFFFFFF, $l2);
$t58 = $l3 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
} while (false);
$t60 = $l2 + 352; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l13 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = C1098::f1098($l4, $l1);
$l14 = $t61;
do {
do {
$t62 = $l13 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l15 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l15 + 16; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l10 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l10 < 24);
if ($t64) { break 1; }
$l10 = (($l10 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t65 = $l15; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ($l10 < (unpack('V', $__astroCompiler_M, $t65)[1]));
if ($t66) { break 1; }
$t67 = $l15 + 16; $t68 = $l10; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
break 2;
} while (false);
$t69 = C7214::f7214($l13, 4, 24);
$l10 = $t69;
$t70 = ($l10 === 0);
if ($t70) { break 7; }
} while (false);
$t71 = $l10 + 20; $t72 = 4294967295; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l10 + 16; $t74 = $l14; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l10 + 12; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l10 + 8; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l10; $t80 = 0; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l7 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l15 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l7; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l13 = unpack('V', $__astroCompiler_M, $t82)[1];
do {
do {
$t83 = $l2 + 352; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l4 + 8; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l1 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l1 + 16; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l7 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = ($l7 < 60);
if ($t86) { break 1; }
$l7 = (($l7 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t87 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ($l7 < (unpack('V', $__astroCompiler_M, $t87)[1]));
if ($t88) { break 1; }
$t89 = $l1 + 16; $t90 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
break 2;
} while (false);
$t91 = C7214::f7214($l4, 4, 60);
$l7 = $t91;
$t92 = ($l7 === 0);
if ($t92) { break 7; }
} while (false);
$t93 = $l7 + 51; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l7 + 50; $t96 = 1; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l7 + 48; $t98 = 0; if ($t97 < 0 || $t97 + 2 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255);
$t99 = $l7 + 44; $t100 = 4294967295; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l7 + 36; $t102 = $l12; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l7 + 32; $t104 = 0; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l7 + 28; $t106 = $l10; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l7 + 24; $t108 = 65; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l7 + 20; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l7 + 16; $t112 = 0; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l7 + 8; $t114 = 4; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l7 + 4; $t116 = $l15; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l7; $t118 = $l13; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l7 + 55; $t120 = 65280; if ($t119 < 0 || $t119 + 2 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255);
$t121 = $l7 + 40; $t122 = $l11; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l9; $t124 = $l7; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l5; $t126 = 2; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l7 + 8) & 0xFFFFFFFF;
$t127 = (($l7 + 4) & 0xFFFFFFFF); if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l7 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l7 + 24; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$t129 = ((ord($__astroCompiler_M[$t128])) !== 65);
if ($t129) { continue 5; }
$t130 = $l7 + 28; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l10 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l10 + 8; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l7 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l10 + 12; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l10 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l3 + 84; $t134 = ($l7 + $l10) & 0xFFFFFFFF; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 80; $t136 = $l7; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
C5932::f5932(($l3 + 48) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t137 = $l3 + 48; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$t138 = ((ord($__astroCompiler_M[$t137])) === 0);
if ($t138) { continue 5; }
$t139 = $l3 + 49; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$t140 = (((ord($__astroCompiler_M[$t139])) & 255) !== 95);
if ($t140) { continue 5; }
C5932::f5932(($l3 + 40) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t141 = $l3 + 40; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$t142 = ((ord($__astroCompiler_M[$t141])) === 0);
if ($t142) { break 4; }
$t143 = $l3 + 41; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$t144 = (((((ord($__astroCompiler_M[$t143])) + 4294967247) & 0xFFFFFFFF) & 255) >= 9);
if ($t144) { continue 5; }
C1123::f1123(($l3 + 32) & 0xFFFFFFFF, $l7, $l10, 1, 1100984);
$t145 = $l3 + 32; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l3 + 36; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
C692::f692(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t145)[1], unpack('V', $__astroCompiler_M, $t146)[1]);
continue 5;
} while (false);
C301::f301(($l3 + 64) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1099700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t147 = $l3 + 76; $t148 = 1; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
