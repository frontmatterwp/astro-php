<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2839 {
public static function f2839($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C6182::f6182($l2);
$t1 = $l3 + 352; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C2616::f2616(($l4 + 104) & 0xFFFFFFFF, $t0, unpack('V', $__astroCompiler_M, $t1)[1]);
$t2 = $l4 + 108; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l4 + 116; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 104; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 112; $t7 = ord($__astroCompiler_M[$t5]); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
C2825::f2825(($l4 + 96) & 0xFFFFFFFF, $l1, ($l4 + 112) & 0xFFFFFFFF, $l3);
do {
do {
do {
do {
do {
$t8 = $l4 + 96; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = ord($__astroCompiler_M[$t8]);
$t9 = ($l1 === 255);
if ($t9) { break 1; }
$t10 = $l4 + 100; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 112; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 116; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C2809::f2809(($l4 + 88) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t10)[1], ord($__astroCompiler_M[$t11]), unpack('V', $__astroCompiler_M, $t12)[1], $l3);
$l5 = 18;
$t13 = $l4 + 92; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
break 2;
} while (false);
$t14 = $l4 + 112; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l5 = ord($__astroCompiler_M[$t14]);
$t15 = $l4 + 116; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 228; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = ($l4 + 224) & 0xFFFFFFFF;
$l7 = $l5;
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
do {
$l7 = $l7 & 255;
$t18 = ($l7 + 4294967248) & 0xFFFFFFFF;
if ($t18 === 0) { break 4; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } else { break 1; }
} while (false);
$t19 = ($l7 !== 15);
if ($t19) { break 5; }
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 40; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ord($__astroCompiler_M[$t21]);
if ($t22) { break 4; }
$t23 = C6182::f6182(($l1 + 8) & 0xFFFFFFFF);
$l1 = $t23;
break 8;
} while (false);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l1 + 44; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 3; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
break 7;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l1 + 44; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ord($__astroCompiler_M[$t28]);
if ($t29) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
break 6;
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 28; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 0);
if ($t32) { break 4; }
} while (false);
do {
do {
$t33 = ((($l5 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t33) { break 1; }
$l8 = 0;
$t34 = ($l5 === 15);
if ($t34) { break 2; }
C11753::f11753(1094512, 40, 1098672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1393::f1393(($l4 + 80) & 0xFFFFFFFF, $l5, $l6);
$t35 = $l4 + 80; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l8 = ord($__astroCompiler_M[$t35]);
$t36 = $l4 + 84; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
} while (false);
do {
do {
$t37 = $l3 + 352; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l5 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l7 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l7 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l1 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = ($l1 < 20);
if ($t40) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t41 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ($l1 < (unpack('V', $__astroCompiler_M, $t41)[1]));
if ($t42) { break 1; }
$t43 = $l7 + 16; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = C7214::f7214($l5, 4, 20);
$l1 = $t45;
$t46 = ($l1 === 0);
if ($t46) { break 3; }
} while (false);
$t47 = $l1 + 16; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 12; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 8; $t52 = $l8; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l1; $t54 = 0; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$l5 = 16;
break 6;
} while (false);
$t55 = $l4 + 124; $t56 = $l6; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 120; $t58 = $l5; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
do {
do {
do {
do {
$t59 = $l5;
if ($t59 === 0) { break 2; } elseif ($t59 === 1) { break 2; } elseif ($t59 === 2) { break 2; } elseif ($t59 === 3) { break 2; } elseif ($t59 === 4) { break 2; } elseif ($t59 === 5) { break 2; } elseif ($t59 === 6) { break 3; } elseif ($t59 === 7) { break 4; } elseif ($t59 === 8) { break 10; } elseif ($t59 === 9) { break 2; } else { break 1; }
} while (false);
$t60 = ($l5 !== 27);
if ($t60) { break 9; }
} while (false);
$t61 = $l3 + 352; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l8 = unpack('V', $__astroCompiler_M, $t61)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t62 = ($l1 === 16);
if ($t62) { break 2; }
C6234::f6234(($l4 + 56) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l8);
$l7 = ((($l4 + 144) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t63 = $l4 + 60; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = (($l7 + 4) & 0xFFFFFFFF); $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l4 + 56; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = $l7; $t68 = ord($__astroCompiler_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t69 = $l4 + 156; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l8 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l4 + 152; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$l9 = ord($__astroCompiler_M[$t70]);
$t71 = $l4 + 148; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l1 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l4 + 144; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l7 = ord($__astroCompiler_M[$t72]);
break 10;
} while (false);
$l5 = 6;
$t73 = $l6 + 28; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = unpack('V', $__astroCompiler_M, $t73)[1];
if ($t74) { break 7; }
$l10 = ($l6 + 8) & 0xFFFFFFFF;
$t75 = $l3 + 352; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l7 = unpack('V', $__astroCompiler_M, $t75)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t76 = ($l1 === 16);
if ($t76) { break 2; }
$t77 = $l6 + 4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l5 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l6; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l8 = unpack('V', $__astroCompiler_M, $t78)[1];
C5931::f5931(($l4 + 64) & 0xFFFFFFFF, $l10);
$t79 = $l4 + 64; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l9 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 68; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C1130::f1130(($l4 + 176) & 0xFFFFFFFF, $l7, $l9, ($l9 + (((unpack('V', $__astroCompiler_M, $t80)[1]) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t81 = $l4 + 204; $t82 = $l7; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 200; $t84 = 0; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 192; $t86 = 4; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$l9 = ((($l4 + 160) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t87 = C2778::f2778($l7, $l8, $l5, ($l4 + 176) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$t88 = (($l9 + 4) & 0xFFFFFFFF); $t89 = $t87; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l9; $t91 = 6; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 6;
$t92 = $l4 + 172; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l8 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l4 + 168; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$l9 = ord($__astroCompiler_M[$t93]);
$t94 = $l4 + 164; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l1 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l4 + 160; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l7 = ord($__astroCompiler_M[$t95]);
break 9;
} while (false);
do {
$l7 = ($l3 + 224) & 0xFFFFFFFF;
$t96 = C1091::f1091($l6);
$l5 = $t96;
$t97 = C1092::f1092($l7, $l5);
$t98 = $t97 + 8; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l1 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = ($l1 === 0);
if ($t99) { break 1; }
$t100 = $l4 + 204; $t101 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l6 + 16; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l4 + 200; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l6 + 8; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l4 + 192; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t108 = ($l1 === 16);
if ($t108) { break 2; }
$t109 = $l6; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l6 + 4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
C1076::f1076(($l4 + 72) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t109)[1], unpack('V', $__astroCompiler_M, $t110)[1], $l3);
$l7 = ((($l4 + 208) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t111 = $l7; $t112 = 7; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255);
$t113 = $l4 + 76; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = (($l7 + 4) & 0xFFFFFFFF); $t115 = unpack('V', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t116 = $l4 + 220; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l8 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l4 + 216; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$l9 = ord($__astroCompiler_M[$t117]);
$t118 = $l4 + 212; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l1 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = $l4 + 208; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$l7 = ord($__astroCompiler_M[$t119]);
$l5 = 7;
break 9;
} while (false);
$t120 = C2845::f2845($l7, $l5);
$t121 = $t120 + 12; $t122 = 1; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255);
$t123 = $l6 + 8; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = $l6 + 12; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
C2835::f2835(($l4 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t123)[1], unpack('V', $__astroCompiler_M, $t124)[1], $l3);
$l5 = 7;
break 7;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$t125 = $l1; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$l7 = ord($__astroCompiler_M[$t125]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t126 = $l4 + 124; $t127 = $l1; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 120; $t129 = $l5; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255);
$l6 = $l1;
} while (false);
C1314::f1314(($l4 + 128) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l3);
} while (false);
$t130 = $l3 + 352; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l7 = unpack('V', $__astroCompiler_M, $t130)[1];
C1067::f1067(($l4 + 48) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, 2, $l3);
$l1 = 0;
$t131 = $l4 + 52; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
C1394::f1394(($l4 + 40) & 0xFFFFFFFF, $l7, 0, 0, 0, unpack('V', $__astroCompiler_M, $t131)[1], $l5, $l6);
$t132 = $l4 + 44; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l6 = unpack('V', $__astroCompiler_M, $t132)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t133 = ($l1 === 16);
if ($t133) { break 2; }
C1075::f1075(($l4 + 32) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l3);
$l7 = ((($l4 + 224) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t134 = $l7; $t135 = 7; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
$t136 = $l4 + 36; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = (($l7 + 4) & 0xFFFFFFFF); $t138 = unpack('V', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 12;
$t139 = $l4 + 236; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l4 + 232; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$l9 = ord($__astroCompiler_M[$t140]);
$t141 = $l4 + 228; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l1 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = $l4 + 224; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$l7 = ord($__astroCompiler_M[$t142]);
} while (false);
$t143 = $l2 + 4; $t144 = $l1; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l2; $t146 = $l7; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255);
$t147 = $l3 + 352; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l1 = unpack('V', $__astroCompiler_M, $t147)[1];
$t148 = $l3 + 205; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$l2 = ord($__astroCompiler_M[$t148]);
$t149 = C2783::f2783($l1);
C2774::f2774(($l4 + 24) & 0xFFFFFFFF, $l1, 0, 0, $l5, $l6, (($l2 << (1 & 31)) & 0xFFFFFFFF) ^ 2, 1, $t149);
$l3 = 14;
$t150 = $l4 + 28; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l7 = unpack('V', $__astroCompiler_M, $t150)[1];
do {
$t151 = $l2;
if ($t151) { break 1; }
C1159::f1159(($l4 + 16) & 0xFFFFFFFF, $l1);
$t152 = $l4 + 20; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
C2774::f2774(($l4 + 8) & 0xFFFFFFFF, $l1, 0, 0, $l9, $l8, 2, 28, unpack('V', $__astroCompiler_M, $t152)[1]);
$t153 = $l4 + 12; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
C2777::f2777($l4, $l1, 0, 0, 14, $l7, 0, 14, unpack('V', $__astroCompiler_M, $t153)[1]);
$l3 = 21;
$t154 = $l4 + 4; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l7 = unpack('V', $__astroCompiler_M, $t154)[1];
} while (false);
$t155 = $l0 + 4; $t156 = $l7; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0; $t158 = $l3; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
$__astroCompiler_G0 = ($l4 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
