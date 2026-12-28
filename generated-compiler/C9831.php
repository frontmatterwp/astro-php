<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9831 {
public static function f9831($l0, $l1, $l2) {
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
$l9 = 0.0;
$l3 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 !== 5);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 16; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 20; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l6 = ord($__astroCompiler_M[$t8]);
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 128; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 120; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
C9831::f9831(($l3 + 72) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2);
$t19 = $l3 + 76; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 24; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 84; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 32; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 72; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l4 === 4294967294);
if ($t26) { break 2; }
$t27 = $l3 + 104; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 32; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 96; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 24; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l3 + 88; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 16; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l3 + 32; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 12; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 24; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l0; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C8883::f8883($l5);
break 3;
} while (false);
do {
do {
do {
do {
$t44 = $l4;
if ($t44 === 0) { break 9; } elseif ($t44 === 1) { break 7; } elseif ($t44 === 2) { break 2; } elseif ($t44 === 3) { break 3; } elseif ($t44 === 4) { break 4; } elseif ($t44 === 5) { break 1; } elseif ($t44 === 6) { break 9; } else { break 9; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = (unpack('V', $__astroCompiler_M, $t45)[1]) + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = unpack('g', $__astroCompiler_M, $t46)[1];
break 6;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (unpack('V', $__astroCompiler_M, $t47)[1]) + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l9 = unpack('g', $__astroCompiler_M, $t48)[1];
break 5;
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = (unpack('V', $__astroCompiler_M, $t49)[1]) + 16; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l9 = unpack('g', $__astroCompiler_M, $t50)[1];
break 4;
} while (false);
$t51 = $l3 + 24; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l3 + 56; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 32; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l3 + 64; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 5; $t58 = $l6; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$t59 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l4 + 28; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l4 + 24; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l4 + 20; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l5 + 8; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l3 + 128; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l5; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l3 + 120; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
C9831::f9831(($l3 + 72) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2);
$t72 = $l3 + 76; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l3 + 24; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 84; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l3 + 32; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
do {
do {
$t78 = $l3 + 72; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l2 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l2 === 4294967294);
if ($t79) { break 1; }
$t80 = $l3 + 104; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 32; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 96; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 24; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l3 + 88; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 16; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l3 + 32; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 12; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 24; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 4; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
C8883::f8883(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$t95 = $l3 + 24; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l3 + 40; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 32; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l3 + 48; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = C7522::f7522(12);
$l1 = $t101;
$t102 = $l3 + 64; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l1 + 8; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 56; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l1; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = C7522::f7522(12);
$l4 = $t108;
$t109 = $l0 + 12; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 8; $t112 = $l1; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0 + 4; $t114 = 5; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255);
$t115 = $l3 + 48; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l4 + 8; $t117 = unpack('V', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 40; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l4; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
} while (false);
$t121 = $l0; $t122 = $l2; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
} while (false);
C8885::f8885(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
$t123 = $l1 + 4; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$l9 = __f32(__fdiv((__f32((float)(ord($__astroCompiler_M[$t123])))), (255.0)));
} while (false);
$t124 = $l2 + 5; if ($t124 < 0 || $t124 + 1 > $__astroCompiler_N) __oob($t124);
$l5 = ord($__astroCompiler_M[$t124]);
$t125 = $l2; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l4 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l4 + 28; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l6 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l4 + 24; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l7 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l4 + 20; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l8 = unpack('V', $__astroCompiler_M, $t128)[1];
C9203::f9203(($l3 + 160) & 0xFFFFFFFF, $l2, 47);
do {
$t129 = $l3 + 160; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = ((unpack('V', $__astroCompiler_M, $t129)[1]) === 4294967295);
if ($t130) { break 1; }
$t131 = $l2 + 5; $t132 = $l5; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255);
$t133 = $l2; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l4 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l4 + 28; $t135 = $l6; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l4 + 24; $t137 = $l7; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l4 + 20; $t139 = $l8; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
} while (false);
$t140 = $l3 + 160; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l4 = unpack('V', $__astroCompiler_M, $t140)[1];
C7422::f7422(($l3 + 160) & 0xFFFFFFFF);
do {
$t141 = ($l4 !== 4294967295);
if ($t141) { break 1; }
$t142 = $l3 + 100; $t143 = 0; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l3 + 92; $t145 = 0; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l3 + 116; $t147 = 1; if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255);
$t148 = $l3 + 114; $t149 = 0; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255);
$t150 = $l3 + 112; $t151 = 0; if ($t150 < 0 || $t150 + 2 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255);
$t152 = $l3 + 108; $t153 = $l9; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
__stb($__astroCompiler_M, $t152, pack('g', $t153));
$t154 = $l3 + 88; $t155 = 1; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 80; $t157 = 1; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l3 + 72; $t159 = 1; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
C10023::f10023(($l3 + 120) & 0xFFFFFFFF, $l2, ($l3 + 72) & 0xFFFFFFFF, 1.0);
$t160 = $l3 + 124; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l9 = unpack('g', $__astroCompiler_M, $t160)[1];
do {
$t161 = $l3 + 120; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l2 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = ($l2 === 4294967294);
if ($t162) { break 1; }
$t163 = $l3 + 152; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 32; $t165 = unpack('V', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l3 + 144; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 24; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l3 + 136; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 16; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l3 + 128; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 8; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l0 + 4; $t176 = $l9; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
__stb($__astroCompiler_M, $t175, pack('g', $t176));
$t177 = $l0; $t178 = $l2; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
break 4;
} while (false);
$l9 = (($l9 < (0.0))) ? (0.0) : $l9;
$l9 = (($l9 > (1.0))) ? (1.0) : $l9;
} while (false);
C10801::f10801(($l0 + 4) & 0xFFFFFFFF, $l1, $l9);
$t179 = $l0; $t180 = 4294967294; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
break 3;
} while (false);
C7511::f7511(($l3 + 8) & 0xFFFFFFFF, $l2);
$t181 = $l3 + 8; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 28; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l0; $t185 = 33; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
} while (false);
C8883::f8883($l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
