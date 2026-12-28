<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2388 {
public static function f2388($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 1;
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
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 11; } elseif ($t1 === 4) { break 11; } else { break 2; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$l7 = ($l6 + 24) & 0xFFFFFFFF;
$t5 = C2639::f2639($l7);
$l1 = $t5;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$t7 = C2640::f2640($l1, $l4);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l4 + 352; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C2616::f2616(($l2 + 24) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2641::f2641(($l2 + 148) & 0xFFFFFFFF, ord($__astroCompiler_M[$t10]), unpack('V', $__astroCompiler_M, $t11)[1], $l4);
$t12 = $l2 + 156; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ord($__astroCompiler_M[$t12]);
$t13 = $l2 + 160; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 148; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 152; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2642::f2642($l5, ord($__astroCompiler_M[$t14]), unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l6 + 28; $t17 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l6 + 24; $t19 = $l1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
break 11;
} while (false);
$t20 = $l7; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) !== 65);
if ($t21) { break 10; }
$l3 = ($l5 + 36) & 0xFFFFFFFF;
$t22 = $l6 + 32; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 352; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C2623::f2623(unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$l1 = $t24;
$t25 = $l6 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
do {
$t26 = $l6 + 41; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) === 3);
if ($t27) { break 1; }
C2643::f2643(($l2 + 128) & 0xFFFFFFFF, $l3, $l7);
break 2;
} while (false);
C2644::f2644(($l2 + 128) & 0xFFFFFFFF, $l3, $l7);
} while (false);
$t28 = $l2 + 139; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) !== 2);
if ($t29) { break 2; }
C11809::f11809(1098736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l4 + 70; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 0);
if ($t32) { break 9; }
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
$l6 = ($l3 + 8) & 0xFFFFFFFF;
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l1 = unpack('V', $__astroCompiler_M, $t34)[1];
$l7 = 1;
$t35 = C2645::f2645($l3);
$l5 = $t35;
$t36 = C2646::f2646($l1);
$l0 = $t36 & 1;
do {
do {
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) !== 1);
if ($t38) { break 1; }
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, $l6);
$t39 = $l2 + 20; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) === 0);
if ($t40) { break 5; }
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l8 === 0);
if ($t42) { break 5; }
$t43 = $l8; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) !== 6);
if ($t44) { break 1; }
$t45 = $l8 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 8) & 0xFFFFFFFF;
$l6 = 1;
do {
$t46 = ($l0 === 0);
if ($t46) { break 1; }
$t47 = $l4 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (unpack('V', $__astroCompiler_M, $t47)[1]) + 28; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l6 = (int)(((unpack('V', $__astroCompiler_M, $t48)[1]) !== 0));
} while (false);
$t49 = $l2 + 168; $t50 = $l6; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l2 + 156; $t52 = 0; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l2 + 152; $t54 = 0; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l2 + 148; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 169; $t58 = $l0 ^ 1; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$t59 = $l2 + 164; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C2091::f2091(($l2 + 148) & 0xFFFFFFFF, $l3);
$t61 = $l1 + 352; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C2616::f2616($l2, $l3, unpack('V', $__astroCompiler_M, $t61)[1]);
$t62 = $l2 + 4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l3 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l2; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l0 = ord($__astroCompiler_M[$t63]);
break 2;
} while (false);
do {
$t64 = ($l0 === 0);
if ($t64) { break 1; }
$t65 = $l4 + 36; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = (unpack('V', $__astroCompiler_M, $t65)[1]) + 28; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l7 = (int)(((unpack('V', $__astroCompiler_M, $t66)[1]) !== 0));
} while (false);
$t67 = $l2 + 168; $t68 = $l7; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l2 + 156; $t70 = 4294967296; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 164; $t72 = $l1; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 152; $t74 = 0; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
$t75 = $l2 + 148; $t76 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 169; $t78 = $l0 ^ 1; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
C2094::f2094(($l2 + 148) & 0xFFFFFFFF, $l6);
$l7 = ($l1 + 224) & 0xFFFFFFFF;
$t79 = C2647::f2647($l7, $l5);
$t80 = $t79; $t81 = $l0 | 12; if ($t80 < 0 || $t80 + 2 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255);
$t82 = $l1 + 308; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C5782::f5782($l7, $l5, unpack('V', $__astroCompiler_M, $t82)[1]);
$t83 = $l6 + 8; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$l10 = unpack('P', $__astroCompiler_M, $t83)[1];
$t84 = $l6; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$l11 = unpack('P', $__astroCompiler_M, $t84)[1];
$t85 = $l3 + 8; $t86 = 4; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l1 + 352; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 20; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 16; $t91 = 0; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 128; $t93 = $l11; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l2 + 136; $t95 = $l10; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l3 + 4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
C2648::f2648(($l2 + 8) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t96)[1], unpack('V', $__astroCompiler_M, $t97)[1], $l1);
$t98 = $l2 + 12; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l3 = unpack('V', $__astroCompiler_M, $t98)[1];
$l0 = 15;
} while (false);
C2649::f2649($l4, $l0, $l3, $l1);
break 8;
} while (false);
$t99 = $l6; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l1; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l2 + 128; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l3 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = $l3 + 12; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l7 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l3 + 8; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l8 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l3; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$l10 = unpack('P', $__astroCompiler_M, $t105)[1];
$t106 = $l1 + 8; $t107 = 0; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l1 + 16; $t109 = $l10; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l1 + 24; $t111 = $l8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 32; $t113 = $l7; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 28; $t115 = 4294967295; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l3 = 0;
$t116 = $l1 + 64; $t117 = 0; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255);
$l7 = ($l4 + 224) & 0xFFFFFFFF;
$t118 = C2650::f2650($l1);
$l8 = $t118;
$t119 = $l4 + 308; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
C5782::f5782($l7, $l8, unpack('V', $__astroCompiler_M, $t119)[1]);
$t120 = C2646::f2646($l4);
$l9 = $t120;
$t121 = C2647::f2647($l7, $l8);
$l7 = $t121;
$t122 = $l7; if ($t122 < 0 || $t122 + 2 > $__astroCompiler_N) __oob($t122);
$t123 = $l7; $t124 = ((ord($__astroCompiler_M[$t122]) | (ord($__astroCompiler_M[$t122 + 1]) << 8))) & (($l9 & 1) | 65150); if ($t123 < 0 || $t123 + 2 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255);
$t125 = $l2 + 152; $t126 = $l5; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l2 + 148; $t128 = $l4; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l6 + 43; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$t130 = $l2 + 156; $t131 = ((ord($__astroCompiler_M[$t129])) + 1) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
C2168::f2168(($l2 + 148) & 0xFFFFFFFF, $l1, $l2);
$t132 = $l0 + 8; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
C2642::f2642(unpack('V', $__astroCompiler_M, $t132)[1], 33, $l1);
break 8;
} while (false);
do {
do {
$t133 = $l1 + 4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l1 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l1 + 50; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$t135 = ord($__astroCompiler_M[$t134]);
if ($t135) { break 1; }
$l3 = 0;
$t136 = $l1 + 49; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$t137 = ((ord($__astroCompiler_M[$t136])) === 0);
if ($t137) { break 9; }
$t138 = $l0 + 4; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l4 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = $l0; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l0 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l1 + 24; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$t141 = ((ord($__astroCompiler_M[$t140])) === 12);
if ($t141) { break 2; }
$t142 = $l1 + 36; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$t143 = ((ord($__astroCompiler_M[$t142])) !== 255);
if ($t143) { break 9; }
$t144 = $l0 + 68; if ($t144 < 0 || $t144 + 1 > $__astroCompiler_N) __oob($t144);
$t145 = (((ord($__astroCompiler_M[$t144])) & 1) === 0);
if ($t145) { break 9; }
$t146 = $l0 + 71; if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$t147 = (((ord($__astroCompiler_M[$t146])) & 1) === 0);
if ($t147) { break 9; }
C2651::f2651($l0, $l1, $l4);
break 9;
} while (false);
$t148 = $l1 + 36; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$l4 = ord($__astroCompiler_M[$t148]);
$t149 = $l1 + 36; $t150 = 255; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255);
$t151 = $l0 + 4; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l3 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l0; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l0 = unpack('V', $__astroCompiler_M, $t152)[1];
do {
do {
$t153 = ($l4 === 255);
if ($t153) { break 1; }
$t154 = $l1 + 40; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = $l2 + 132; $t156 = unpack('V', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l2 + 128; $t158 = $l4; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
$l4 = 1;
do {
$t159 = C2646::f2646($l3);
$l6 = $t159;
$t160 = (($l6 & 1) === 0);
if ($t160) { break 1; }
$t161 = $l0 + 36; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$t162 = (unpack('V', $__astroCompiler_M, $t161)[1]) + 28; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l4 = (int)(((unpack('V', $__astroCompiler_M, $t162)[1]) !== 0));
} while (false);
$t163 = $l2 + 168; $t164 = $l4; if ($t163 < 0 || $t163 + 1 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255);
$t165 = $l2 + 156; $t166 = 0; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l2 + 164; $t168 = $l3; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l2 + 152; $t170 = 0; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255);
$t171 = $l2 + 148; $t172 = $l0; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l2 + 169; $t174 = ($l6 ^ 4294967295) & 1; if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255);
C2091::f2091(($l2 + 148) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t175 = $l2 + 128; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$l4 = ord($__astroCompiler_M[$t175]);
$t176 = $l2 + 132; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l6 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l1 + 24; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = ((ord($__astroCompiler_M[$t177])) !== 65);
if ($t178) { break 2; }
$t179 = $l1; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l5 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = $l1 + 4; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l8 = unpack('V', $__astroCompiler_M, $t180)[1];
break 8;
} while (false);
$t181 = $l1 + 24; if ($t181 < 0 || $t181 + 1 > $__astroCompiler_N) __oob($t181);
$t182 = ((ord($__astroCompiler_M[$t181])) === 65);
if ($t182) { break 6; }
do {
$t183 = $l0 + 68; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$t184 = ((ord($__astroCompiler_M[$t183])) !== 1);
if ($t184) { break 1; }
$t185 = $l0 + 71; if ($t185 < 0 || $t185 + 1 > $__astroCompiler_N) __oob($t185);
$t186 = (ord($__astroCompiler_M[$t185])) & 1;
if ($t186) { break 5; }
} while (false);
$t187 = $l3 + 352; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
C1159::f1159(($l2 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t187)[1]);
$l4 = 28;
$t188 = $l2 + 100; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l6 = unpack('V', $__astroCompiler_M, $t188)[1];
} while (false);
do {
do {
$t189 = $l0 + 36; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l5 = unpack('V', $__astroCompiler_M, $t189)[1];
$t190 = $l5 + 84; if ($t190 < 0 || $t190 + 1 > $__astroCompiler_N) __oob($t190);
$t191 = ord($__astroCompiler_M[$t190]);
if ($t191) { break 1; }
do {
$t192 = $l5 + 44; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = ((unpack('V', $__astroCompiler_M, $t192)[1]) === 0);
if ($t193) { break 1; }
$l5 = ($l5 + 44) & 0xFFFFFFFF;
break 3;
} while (false);
C11809::f11809(1107816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l5 + 28; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = ((unpack('V', $__astroCompiler_M, $t194)[1]) === 0);
if ($t195) { break 5; }
$l5 = ($l5 + 28) & 0xFFFFFFFF;
} while (false);
C1075::f1075(($l2 + 88) & 0xFFFFFFFF, $l5, $l3);
$t196 = $l2 + 92; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
C2652::f2652(($l2 + 80) & 0xFFFFFFFF, $l0, $l1, $l4, $l6, 7, unpack('V', $__astroCompiler_M, $t196)[1], 1, $l3);
$t197 = $l2 + 80; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$t198 = $l2 + 84; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
C2649::f2649($l0, ord($__astroCompiler_M[$t197]), unpack('V', $__astroCompiler_M, $t198)[1], $l3);
break 7;
} while (false);
$t199 = $l4 + 352; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
C2616::f2616(($l2 + 104) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t199)[1]);
do {
do {
$t200 = $l2 + 104; if ($t200 < 0 || $t200 + 1 > $__astroCompiler_N) __oob($t200);
$l1 = ord($__astroCompiler_M[$t200]);
$t201 = $l1;
if ($t201 === 0) { break 2; } elseif ($t201 === 1) { break 2; } elseif ($t201 === 2) { break 2; } elseif ($t201 === 3) { break 2; } elseif ($t201 === 4) { break 2; } elseif ($t201 === 5) { break 2; } elseif ($t201 === 6) { break 2; } elseif ($t201 === 7) { break 2; } elseif ($t201 === 8) { break 2; } elseif ($t201 === 9) { break 2; } elseif ($t201 === 10) { break 2; } elseif ($t201 === 11) { break 2; } elseif ($t201 === 12) { break 2; } elseif ($t201 === 13) { break 2; } elseif ($t201 === 14) { break 2; } elseif ($t201 === 15) { break 2; } elseif ($t201 === 16) { break 2; } elseif ($t201 === 17) { break 2; } elseif ($t201 === 18) { break 2; } elseif ($t201 === 19) { break 2; } elseif ($t201 === 20) { break 2; } elseif ($t201 === 21) { break 2; } elseif ($t201 === 22) { break 2; } elseif ($t201 === 23) { break 2; } elseif ($t201 === 24) { break 2; } elseif ($t201 === 25) { break 2; } elseif ($t201 === 26) { break 2; } elseif ($t201 === 27) { break 2; } elseif ($t201 === 28) { break 2; } elseif ($t201 === 29) { break 2; } elseif ($t201 === 30) { break 2; } elseif ($t201 === 31) { break 2; } elseif ($t201 === 32) { break 2; } elseif ($t201 === 33) { break 2; } elseif ($t201 === 34) { break 2; } elseif ($t201 === 35) { break 2; } elseif ($t201 === 36) { break 2; } elseif ($t201 === 37) { break 2; } elseif ($t201 === 38) { break 2; } elseif ($t201 === 39) { break 2; } elseif ($t201 === 40) { break 1; } elseif ($t201 === 41) { break 1; } elseif ($t201 === 42) { break 1; } elseif ($t201 === 43) { break 1; } elseif ($t201 === 44) { break 1; } elseif ($t201 === 45) { break 1; } elseif ($t201 === 46) { break 1; } elseif ($t201 === 47) { break 1; } elseif ($t201 === 48) { break 2; } elseif ($t201 === 49) { break 2; } elseif ($t201 === 50) { break 2; } else { break 1; }
} while (false);
C11813::f11813(1097148, 43, ($l2 + 175) & 0xFFFFFFFF, 1097208, 1107976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t202 = $l2 + 108; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
C2642::f2642($l0, $l1, unpack('V', $__astroCompiler_M, $t202)[1]);
break 7;
} while (false);
C11809::f11809(1098768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2651::f2651($l0, $l1, $l3);
break 4;
} while (false);
C11809::f11809(1107832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t203 = $l1; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l5 = unpack('V', $__astroCompiler_M, $t203)[1];
$t204 = $l1 + 4; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l8 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = $l3 + 352; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
C1159::f1159(($l2 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t205)[1]);
$l4 = 28;
$t206 = $l2 + 76; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$l6 = unpack('V', $__astroCompiler_M, $t206)[1];
} while (false);
$t207 = $l1 + 28; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l7 = unpack('V', $__astroCompiler_M, $t207)[1];
do {
do {
do {
do {
$t208 = $l0 + 69; if ($t208 < 0 || $t208 + 1 > $__astroCompiler_N) __oob($t208);
$t209 = ord($__astroCompiler_M[$t208]);
if ($t209) { break 1; }
$t210 = $l3 + 352; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$l1 = unpack('V', $__astroCompiler_M, $t210)[1];
C2653::f2653(($l2 + 148) & 0xFFFFFFFF, $l3);
do {
do {
$t211 = $l1 + 8; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l8 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = $l8 + 16; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$l5 = unpack('V', $__astroCompiler_M, $t212)[1];
$t213 = ($l5 < 24);
if ($t213) { break 1; }
$l5 = (($l5 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t214 = $l8; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$t215 = ($l5 < (unpack('V', $__astroCompiler_M, $t214)[1]));
if ($t215) { break 1; }
$t216 = $l8 + 16; $t217 = $l5; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
break 2;
} while (false);
$t218 = C7214::f7214($l1, 4, 24);
$l5 = $t218;
$t219 = ($l5 === 0);
if ($t219) { break 3; }
} while (false);
$t220 = $l2 + 164; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l5 + 16; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l2 + 156; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l5 + 8; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l2 + 148; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l5; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
C2654::f2654(($l2 + 64) & 0xFFFFFFFF, $l1, 0, 0, 64, $l5, $l4, $l6);
$t229 = $l2 + 68; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l5 = unpack('V', $__astroCompiler_M, $t229)[1];
do {
do {
$t230 = $l1 + 8; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l6 = unpack('V', $__astroCompiler_M, $t230)[1];
$t231 = $l6 + 16; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l4 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = ($l4 < 8);
if ($t232) { break 1; }
$l4 = (($l4 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t233 = $l6; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = ($l4 < (unpack('V', $__astroCompiler_M, $t233)[1]));
if ($t234) { break 1; }
$t235 = $l6 + 16; $t236 = $l4; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
break 2;
} while (false);
$t237 = C7214::f7214($l1, 4, 8);
$l4 = $t237;
$t238 = ($l4 === 0);
if ($t238) { break 3; }
} while (false);
$t239 = $l4 + 4; $t240 = $l5; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l4; $t242 = 0; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l2 + 160; $t244 = $l1; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l2 + 152; $t246 = 4294967297; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l2 + 148; $t248 = $l4; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
C2655::f2655(($l2 + 56) & 0xFFFFFFFF, $l1, 0, 0, ($l2 + 148) & 0xFFFFFFFF);
$t249 = $l0 + 36; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l1 = unpack('V', $__astroCompiler_M, $t249)[1];
$t250 = $l1; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$t251 = ((unpack('V', $__astroCompiler_M, $t250)[1]) === 4294967295);
if ($t251) { break 3; }
$t252 = $l2 + 60; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l4 = unpack('V', $__astroCompiler_M, $t252)[1];
$t253 = C2656::f2656($l1, ($l7 + 8) & 0xFFFFFFFF, 1107896);
$l6 = ($t253 + 16) & 0xFFFFFFFF;
do {
$t254 = $l1 + 84; if ($t254 < 0 || $t254 + 1 > $__astroCompiler_N) __oob($t254);
$t255 = ord($__astroCompiler_M[$t254]);
if ($t255) { break 1; }
$t256 = C2657::f2657($l6, 23, $l4, $l3);
C2642::f2642(($l0 + 12) & 0xFFFFFFFF, 12, $t256);
break 6;
} while (false);
C2658::f2658(($l2 + 48) & 0xFFFFFFFF, $l6, 23, $l4, $l3);
$t257 = $l2 + 48; if ($t257 < 0 || $t257 + 1 > $__astroCompiler_N) __oob($t257);
$t258 = $l2 + 52; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
C2642::f2642(($l0 + 24) & 0xFFFFFFFF, ord($__astroCompiler_M[$t257]), unpack('V', $__astroCompiler_M, $t258)[1]);
break 5;
} while (false);
do {
do {
$t259 = $l0 + 36; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l1 = unpack('V', $__astroCompiler_M, $t259)[1];
$t260 = $l1 + 84; if ($t260 < 0 || $t260 + 1 > $__astroCompiler_N) __oob($t260);
$t261 = ord($__astroCompiler_M[$t260]);
if ($t261) { break 1; }
do {
$t262 = $l1 + 44; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = ((unpack('V', $__astroCompiler_M, $t262)[1]) === 0);
if ($t263) { break 1; }
$l1 = ($l1 + 44) & 0xFFFFFFFF;
break 3;
} while (false);
C11809::f11809(1107848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t264 = $l1 + 28; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$t265 = ((unpack('V', $__astroCompiler_M, $t264)[1]) === 0);
if ($t265) { break 4; }
$l1 = ($l1 + 28) & 0xFFFFFFFF;
} while (false);
C1075::f1075(($l2 + 40) & 0xFFFFFFFF, $l1, $l3);
$t266 = $l2 + 44; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
C2659::f2659(($l2 + 32) & 0xFFFFFFFF, $l0, $l7, $l4, $l6, 7, unpack('V', $__astroCompiler_M, $t266)[1], $l5, $l8, $l3);
$t267 = $l2 + 36; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
C2649::f2649($l0, 15, unpack('V', $__astroCompiler_M, $t267)[1], $l3);
break 4;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1107880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1107864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
