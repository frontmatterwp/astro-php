<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3310 {
public static function f3310($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 + 4294967285) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 1; } else { break 2; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = C2646::f2646($l2);
$t4 = $t3 & 2;
if ($t4) { break 4; }
C3449::f3449(($l3 + 88) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t5 = $l3 + 92; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 88; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l4 === $l6);
if ($t7) { break 7; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t8 = $l4; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l0 = (ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8));
$t9 = ($l0 === 113);
if ($t9) { break 2; }
$t10 = ($l0 !== 128);
if ($t10) { continue 1; }
break;
}
$l0 = 33;
break 2;
} while (false);
$l0 = 66;
} while (false);
$t11 = (($l4 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (((unpack('V', $__astroCompiler_M, $t11)[1]) + $l0) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 1);
if ($t13) { break 4; }
$t14 = $l5 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 352; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
C2616::f2616(($l3 + 80) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, $l2);
$t17 = $l3 + 80; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 84; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2772::f2772(($l3 + 72) & 0xFFFFFFFF, $l2, $l0, $l4, 0, ord($__astroCompiler_M[$t17]), unpack('V', $__astroCompiler_M, $t18)[1]);
$l4 = 30;
$t19 = $l3 + 76; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
break 3;
} while (false);
$t20 = ($l4 !== 19);
if ($t20) { break 3; }
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 66; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 0);
if ($t23) { break 3; }
$t24 = $l4 + 65; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ord($__astroCompiler_M[$t24]);
if ($t25) { break 3; }
$t26 = C6199::f6199($l4);
$t27 = $t26;
if ($t27) { break 3; }
C2995::f2995(($l3 + 96) & 0xFFFFFFFF, $l0, $l4, $l2);
$l4 = 15;
$t28 = $l3 + 100; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
break 2;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l4 + 33; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t30])) === 0);
if ($t31) { break 2; }
$t32 = $l4 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l7 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 352; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = C2618::f2618(unpack('V', $__astroCompiler_M, $t34)[1], $l6);
$l9 = $t36;
do {
$t37 = $l4 + 32; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) === 0);
if ($t38) { break 1; }
C5931::f5931(($l3 + 64) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
do {
$t39 = $l3 + 68; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) === 0);
if ($t40) { break 1; }
$t41 = $l3 + 64; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l5 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l5 === 0);
if ($t42) { break 1; }
do {
$t43 = $l5; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) !== 6);
if ($t44) { break 1; }
$t45 = $l5 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
C2616::f2616(($l3 + 56) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t45)[1]) + 8) & 0xFFFFFFFF, $l6);
$t46 = $l3 + 60; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l10 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 156; $t48 = $l10; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 56; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l11 = ord($__astroCompiler_M[$t49]);
$t50 = $l3 + 152; $t51 = $l11; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
C6306::f6306(($l3 + 48) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$t52 = $l3 + 48; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 52; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C2773::f2773(($l3 + 40) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], $l11, $l10);
$t54 = $l3 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l5 + 4; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l5; $t58 = 12; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
break 3;
} while (false);
C11753::f11753(1094512, 40, 1100784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t59 = $l4 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = C2620::f2620(unpack('V', $__astroCompiler_M, $t59)[1], $l6);
$l5 = $t60;
$l6 = ($l2 + 224) & 0xFFFFFFFF;
$t61 = C2972::f2972($l4);
$l10 = $t61;
$t62 = C2647::f2647($l6, $l10);
$l4 = $t62;
$t63 = $l4; if ($t63 < 0 || $t63 + 2 > $__astroCompiler_N) __oob($t63);
$t64 = $l4; $t65 = ((ord($__astroCompiler_M[$t63]) | (ord($__astroCompiler_M[$t63 + 1]) << 8))) & 65527; if ($t64 < 0 || $t64 + 2 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255);
C2997::f2997(($l3 + 108) & 0xFFFFFFFF, $l2);
do {
do {
$t66 = $l3 + 108; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l11 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l11;
if ($t67) { break 1; }
$t68 = C2994::f2994($l5);
$t69 = $t68;
if ($t69) { break 1; }
C2996::f2996(($l3 + 32) & 0xFFFFFFFF, $l0, $l5, $l9, $l10, $l2);
$t70 = $l3 + 36; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l2 = unpack('V', $__astroCompiler_M, $t70)[1];
break 2;
} while (false);
$t71 = $l2 + 308; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = C3434::f3434($l6, unpack('V', $__astroCompiler_M, $t71)[1], 4);
$l4 = $t72;
C5782::f5782($l6, $l10, $l4);
C2991::f2991(($l3 + 120) & 0xFFFFFFFF, 0, $l4, 1, $l2);
$t73 = C3434::f3434($l6, $l4, 4);
$l12 = $t73;
$t74 = C2992::f2992($l5, $l12, $l2);
$l13 = $t74;
$t75 = $l2 + 352; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = unpack('V', $__astroCompiler_M, $t75)[1];
$t77 = C2993::f2993(($l3 + 120) & 0xFFFFFFFF, $l2);
C1155::f1155(($l3 + 136) & 0xFFFFFFFF, $t76, 12, $t77);
$t78 = $l2 + 352; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l14 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 164; $t80 = $l14; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 160; $t82 = 0; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 152; $t84 = 4; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = C2778::f2778($l14, 0, 0, ($l3 + 152) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
$l14 = $t85;
do {
do {
$t86 = ($l11 === 0);
if ($t86) { break 1; }
$t87 = $l3 + 112; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 184; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 180; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
C3432::f3432(($l3 + 192) & 0xFFFFFFFF, $l6, ($l3 + 180) & 0xFFFFFFFF, $l4, 32);
$t92 = $l3 + 152; $t93 = 0; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 172; $t95 = 4294967295; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 192; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l3 + 160; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l3 + 200; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l3 + 168; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 204; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l3 + 176; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
break 2;
} while (false);
$t105 = $l3 + 160; $t106 = 0; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
$t107 = C2989::f2989(($l3 + 152) & 0xFFFFFFFF, $l13, $l14, $l12, $l2);
$l6 = $t107;
$t108 = $l2 + 352; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C2773::f2773(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t108)[1], 0, 0, 19, $l6);
$t109 = $l3 + 28; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l6 = unpack('V', $__astroCompiler_M, $t109)[1];
C2998::f2998(($l3 + 16) & 0xFFFFFFFF, $l0, ($l3 + 120) & 0xFFFFFFFF, $l5, $l9, $l10, $l2);
$t110 = $l3 + 16; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$l0 = ord($__astroCompiler_M[$t110]);
$t111 = $l3 + 20; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l5 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = $l2 + 352; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l10 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l3 + 164; $t114 = $l6; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l3 + 160; $t116 = 12; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
$t117 = $l3 + 156; $t118 = $l5; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 152; $t120 = $l0; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255);
C1141::f1141(($l3 + 192) & 0xFFFFFFFF, $l10, ($l3 + 152) & 0xFFFFFFFF);
$t121 = $l2 + 352; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l0 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l3 + 164; $t123 = $l0; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 160; $t125 = 0; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 152; $t127 = 4; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = C2778::f2778($l0, 0, 0, ($l3 + 152) & 0xFFFFFFFF, ($l3 + 192) & 0xFFFFFFFF);
$l0 = $t128;
$t129 = C2990::f2990($l2);
$l6 = $t129;
$t130 = $l3 + 160; $t131 = 0; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = C2989::f2989(($l3 + 152) & 0xFFFFFFFF, $l6, $l0, $l4, $l2);
$l4 = $t132;
$t133 = $l2 + 352; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l2 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l3 + 164; $t135 = $l2; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l3 + 160; $t137 = 0; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l3 + 152; $t139 = 4; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
C1096::f1096(($l3 + 8) & 0xFFFFFFFF, $l2, $l8, $l7, 19, $l4, ($l3 + 152) & 0xFFFFFFFF);
$t140 = $l3 + 12; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l2 = unpack('V', $__astroCompiler_M, $t140)[1];
} while (false);
$l4 = 15;
} while (false);
$t141 = $l1; $t142 = $l4; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
$t143 = $l1 + 4; $t144 = $l2; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
