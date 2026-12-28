<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3207 {
public static function f3207($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 272) & 0xFFFFFFFF;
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
$t1 = ($l4 + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 8; } elseif ($t1 === 2) { break 8; } elseif ($t1 === 3) { break 8; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = ($l4 !== 11);
if ($t2) { break 7; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C2972::f2972($l5);
$t5 = $l5 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2982::f2982(($l3 + 152) & 0xFFFFFFFF, $l0, $t4, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
do {
$t6 = $l3 + 160; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
$t8 = $l5 + 32; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 1);
if ($t9) { break 1; }
$t10 = $l5 + 32; $t11 = 0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = $l5 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 24) & 0xFFFFFFFF;
C2739::f2739(($l3 + 96) & 0xFFFFFFFF, $l5);
$t13 = $l3 + 96; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 6);
if ($t14) { break 6; }
$t15 = $l2 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 100; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l6 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2773::f2773(($l3 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], 0, 0, ord($__astroCompiler_M[$t17]), unpack('V', $__astroCompiler_M, $t18)[1]);
$t19 = $l3 + 92; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C2734::f2734($l5, 12, unpack('V', $__astroCompiler_M, $t19)[1]);
} while (false);
__copy($__astroCompiler_M, ($l3 + 108) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, 44);
break 3;
} while (false);
__copy($__astroCompiler_M, ($l3 + 108) & 0xFFFFFFFF, ($l0 + 172) & 0xFFFFFFFF, 44);
$t20 = $l0 + 180; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C2650::f2650($l5);
$l6 = $t23;
$t24 = $l5 + 52; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 2; }
C2982::f2982(($l3 + 108) & 0xFFFFFFFF, $l0, $l6, $l5, $l2);
} while (false);
$t26 = $l3 + 116; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) === 0);
if ($t27) { break 4; }
$t28 = $l3 + 132; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 176; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 124; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 168; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 116; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 160; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 108; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 152; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l3 + 144; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 208; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 136; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 200; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
C3422::f3422(($l3 + 216) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$t46 = ($l4 === 15);
if ($t46) { break 3; }
$t47 = $l2 + 340; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l4; if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$t49 = (((ord($__astroCompiler_M[$t48]) | (ord($__astroCompiler_M[$t48 + 1]) << 8))) !== 61);
if ($t49) { break 3; }
$t50 = $l4 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = C6197::f6197(((unpack('V', $__astroCompiler_M, $t50)[1]) + 8) & 0xFFFFFFFF);
$l4 = $t51;
$t52 = ($l4 === 0);
if ($t52) { break 3; }
C3422::f3422(($l3 + 232) & 0xFFFFFFFF, $l4);
$l4 = ($l3 + 136) & 0xFFFFFFFF;
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 256; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 248; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
C1075::f1075(($l3 + 80) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
$t59 = $l3 + 84; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
C2730::f2730(($l3 + 248) & 0xFFFFFFFF, 0, 7, unpack('V', $__astroCompiler_M, $t59)[1]);
$t60 = $l2 + 352; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
C1075::f1075(($l3 + 72) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l2);
$t61 = $l3 + 76; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C1096::f1096(($l3 + 64) & 0xFFFFFFFF, $l4, 0, 0, 7, unpack('V', $__astroCompiler_M, $t61)[1], ($l3 + 248) & 0xFFFFFFFF);
$t62 = $l3 + 68; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
C1395::f1395(($l3 + 56) & 0xFFFFFFFF, $l4, 0, 0, 15, unpack('V', $__astroCompiler_M, $t62)[1]);
$t63 = $l3 + 60; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l4 = unpack('V', $__astroCompiler_M, $t63)[1];
C2724::f2724(($l3 + 48) & 0xFFFFFFFF, $l2, 2);
do {
do {
$t64 = $l3 + 48; if ($t64 < 0 || $t64 + 2 > $__astroCompiler_N) __oob($t64);
$t65 = (((ord($__astroCompiler_M[$t64]) | (ord($__astroCompiler_M[$t64 + 1]) << 8))) !== 162);
if ($t65) { break 1; }
$t66 = $l3 + 52; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
break 2;
} while (false);
C2724::f2724(($l3 + 40) & 0xFFFFFFFF, $l2, 1);
$t67 = $l3 + 44; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 268; $t69 = unpack('V', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 40; if ($t70 < 0 || $t70 + 2 > $__astroCompiler_N) __oob($t70);
$t71 = $l3 + 264; $t72 = (ord($__astroCompiler_M[$t70]) | (ord($__astroCompiler_M[$t70 + 1]) << 8)); if ($t71 < 0 || $t71 + 2 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255);
$t73 = C2853::f2853(($l3 + 264) & 0xFFFFFFFF);
$l5 = $t73;
} while (false);
C1318::f1318(($l2 + 128) & 0xFFFFFFFF, $l5, 6, $l4);
break 4;
} while (false);
C11809::f11809(1110560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1100629, 153, 1100708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3449::f3449(($l3 + 32) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t74 = $l3 + 36; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l4 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 32; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l5 = unpack('V', $__astroCompiler_M, $t75)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t76 = ($l4 === $l5);
if ($t76) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t77 = $l4; if ($t77 < 0 || $t77 + 2 > $__astroCompiler_N) __oob($t77);
$l6 = (ord($__astroCompiler_M[$t77]) | (ord($__astroCompiler_M[$t77 + 1]) << 8));
$t78 = (((($l6 + 4294967257) & 0xFFFFFFFF) & 65535) < 2);
if ($t78) { continue 1; }
break;
}
$t79 = (((($l6 + 4294967277) & 0xFFFFFFFF) & 65535) > 2);
if ($t79) { break 1; }
$t80 = $l3 + 160; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l3 + 232; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 168; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l3 + 240; $t85 = unpack('V', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l3 + 172; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$l7 = unpack('P', $__astroCompiler_M, $t86)[1];
$t87 = $l3 + 152; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('P', $__astroCompiler_M, $t87)[1];
$t88 = $l2 + 352; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C6569::f6569(($l3 + 248) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t88)[1]);
$t89 = $l0 + 172; $t90 = $l8; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l0 + 192; $t92 = $l7; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 232; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 180; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 240; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 188; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 248; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 200; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 256; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 208; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
} while (false);
C6306::f6306(($l3 + 24) & 0xFFFFFFFF, $l1);
$t105 = $l3 + 28; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l4 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l3 + 24; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l5 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = $l2 + 352; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t107)[1]);
$t108 = $l3 + 16; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$t109 = $l3 + 20; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
C2730::f2730(($l3 + 200) & 0xFFFFFFFF, 0, ord($__astroCompiler_M[$t108]), unpack('V', $__astroCompiler_M, $t109)[1]);
$t110 = $l2 + 352; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l6 = unpack('V', $__astroCompiler_M, $t110)[1];
C1075::f1075(($l3 + 8) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l2);
$t111 = $l3 + 12; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l2 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = $l3 + 208; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l3 + 256; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l3 + 200; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l3 + 248; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
C1096::f1096($l3, $l6, $l5, $l4, 7, $l2, ($l3 + 248) & 0xFFFFFFFF);
$t118 = $l3 + 4; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l1 + 4; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1; $t122 = 15; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 272) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
