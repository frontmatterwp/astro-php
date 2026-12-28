<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2982 {
public static function f2982($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 528) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 128; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C1168::f1168(($l5 + 248) & 0xFFFFFFFF, ($l1 + 124) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
do {
do {
do {
$t2 = $l5 + 248; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 !== 4294967295);
if ($t3) { break 1; }
$t4 = $l0 + 8; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
break 2;
} while (false);
$t6 = $l5 + 252; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l12 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 136; $t8 = $l12; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l5 + 132; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l6 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l7 = ($l12 & 0xFFFFFFFF);
do {
do {
$t11 = $l1 + 216; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$l2 = ($l5 + 176) & 0xFFFFFFFF;
__fill($__astroCompiler_M, $l2, 0, 65);
$t13 = $l5 + 168; $t14 = 3285377520; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 160; $t16 = 1167088121787636990; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l5 + 152; $t18 = -1167088121787636991; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l5 + 144; $t20 = 0; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l5 + 456; $t22 = ($l5 + 144) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 248; $t24 = ($l5 + 456) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
do {
$t25 = __ltu64(274877906943, $l12);
if ($t25) { break 1; }
C799::f799(($l5 + 112) & 0xFFFFFFFF, 0, $l2, 64, 1094632);
$t26 = $l5 + 112; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l5 + 116; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C2983::f2983(($l5 + 104) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t26)[1], unpack('V', $__astroCompiler_M, $t27)[1], 1094648);
$t28 = $l5 + 104; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l5 + 108; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C3376::f3376(unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], $l7, $l6, 1094664);
break 2;
} while (false);
C2665::f2665(($l5 + 248) & 0xFFFFFFFF, $l7, $l6 >> (6 & 31));
$l8 = $l6 & 63;
C2983::f2983(($l5 + 120) & 0xFFFFFFFF, $l8, $l2, 64, 1094600);
$t30 = $l5 + 120; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l5 + 124; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C3376::f3376(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], ($l7 + ($l6 & 2147483584)) & 0xFFFFFFFF, $l8, 1094616);
$l6 = $l8;
} while (false);
$t32 = $l5 + 240; $t33 = $l6; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
__copy($__astroCompiler_M, ($l5 + 248) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, 104);
$t34 = $l5 + 400; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 392; $t37 = 0; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l5 + 384; $t39 = 0; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l5 + 344; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l7 = ord($__astroCompiler_M[$t40]);
$t41 = $l5 + 248; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$l12 = unpack('P', $__astroCompiler_M, $t41)[1];
$t42 = $l5 + 168; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 424; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 160; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l5 + 416; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l5 + 152; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l5 + 408; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$l13 = $l7;
$l14 = $l12 << (9 & 63);
$t51 = $l13 << (59 & 63);
$l13 = $l14 | ($l13 << (3 & 63));
$t52 = $l5 + 432; $t53 = (($t51 | (($l13 & 65280) << (40 & 63))) | ((($l13 & 16711680) << (24 & 63)) | (($l13 & 4278190080) << (8 & 63)))) | (((($l12 << (1 & 63)) & 4278190080) | ((__shru64($l12, 15)) & 16711680)) | (((__shru64($l12, 31)) & 65280) | (__shru64($l14, 56)))); if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$l8 = ($l5 + 280) & 0xFFFFFFFF;
$t54 = (($l7 + $l8) & 0xFFFFFFFF); $t55 = 128; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l5 + 452; $t57 = ($l5 + 408) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C799::f799(($l5 + 96) & 0xFFFFFFFF, ($l7 + 1) & 0xFFFFFFFF, $l8, 64, 1094712);
$t58 = $l5 + 100; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l2 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l5 + 96; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l6 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t60 = ($l2 === 0);
if ($t60) { break 2; }
$t61 = $l6; $t62 = 0; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t63 = (($l7 & 56) === 56);
if ($t63) { break 1; }
C3376::f3376(($l5 + 336) & 0xFFFFFFFF, 8, ($l5 + 432) & 0xFFFFFFFF, 8, 1094728);
C2664::f2664(($l5 + 452) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
C2664::f2664(($l5 + 452) & 0xFFFFFFFF, $l8);
__fill($__astroCompiler_M, ($l5 + 456) & 0xFFFFFFFF, 0, 64);
C3376::f3376(((($l5 + 456) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF, 8, ($l5 + 432) & 0xFFFFFFFF, 8, 1094744);
C2664::f2664(($l5 + 452) & 0xFFFFFFFF, ($l5 + 456) & 0xFFFFFFFF);
} while (false);
$t64 = $l5 + 344; $t65 = 0; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l5 + 444; $t67 = 17179869204; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l5 + 436; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 432; $t71 = ((($l5 + 384) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 440; $t73 = ($l5 + 384) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C2984::f2984(($l5 + 456) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, ((($l5 + 408) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF);
$t74 = $l5 + 488; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l2 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l5 + 484; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l7 = unpack('V', $__astroCompiler_M, $t75)[1];
$l6 = ($l2 - $l7) & 0xFFFFFFFF;
$l2 = (($l6 > $l2)) ? 0 : $l6;
$t76 = $l5 + 476; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l6 = ((unpack('V', $__astroCompiler_M, $t76)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t77 = $l5 + 464; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l9 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l5 + 472; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l10 = unpack('V', $__astroCompiler_M, $t78)[1];
$l7 = ($l9 + (__mul32($l7, $l10))) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t79 = ($l2 === 0);
if ($t79) { break 2; }
$t80 = ($l9 === 0);
if ($t80) { break 2; }
$t81 = $l6; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l8 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l5 + 456; $t83 = ((($l8 ^ (__rotl32($l8, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l8, 32 - (8 & 31))); if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C3376::f3376($l7, $l10, ($l5 + 456) & 0xFFFFFFFF, 4, 1110728);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + $l10) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = $l5 + 384; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l5 + 456; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l5 + 392; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l5 + 464; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l5 + 400; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l5 + 472; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
do {
do {
$t93 = $l4 + 352; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l2 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l2 + 8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l7 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l7 + 16; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l6 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l6 < 28);
if ($t96) { break 1; }
$l6 = ($l6 + 4294967268) & 0xFFFFFFFF;
$t97 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ($l6 < (unpack('V', $__astroCompiler_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l7 + 16; $t100 = $l6; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 2;
} while (false);
$t101 = C7214::f7214($l2, 1, 28);
$l6 = $t101;
$t102 = ($l6 === 0);
if ($t102) { break 5; }
} while (false);
$t103 = $l6 + 24; $t104 = 0; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l6 + 16; $t106 = 0; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l6 + 8; $t108 = 0; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l6; $t110 = 0; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$l9 = 28;
C2410::f2410(($l5 + 88) & 0xFFFFFFFF, 1100286, ($l5 + 456) & 0xFFFFFFFF, 20, $l6, 28);
$t111 = $l5 + 88; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = ((unpack('V', $__astroCompiler_M, $t111)[1]) !== 1);
if ($t112) { break 2; }
C11813::f11813(1097148, 43, ($l5 + 527) & 0xFFFFFFFF, 1097224, 1100612);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t113 = $l4 + 352; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l2 = unpack('V', $__astroCompiler_M, $t113)[1];
C2474::f2474(($l5 + 80) & 0xFFFFFFFF, $l7, $l6, $l2);
$t114 = $l5 + 84; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l9 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l5 + 80; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l6 = unpack('V', $__astroCompiler_M, $t115)[1];
} while (false);
C1168::f1168(($l5 + 248) & 0xFFFFFFFF, ($l1 + 140) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
$t116 = $l5 + 252; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l10 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l5 + 256; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l5 + 248; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l11 = unpack('V', $__astroCompiler_M, $t118)[1];
$l7 = (int)(($l11 === 4294967295));
$l8 = ($l7) ? 0 : (unpack('V', $__astroCompiler_M, $t117)[1]);
C1182::f1182(($l5 + 144) & 0xFFFFFFFF, $l8, $l2);
$l10 = ($l7) ? 4 : $l10;
$t119 = $l5 + 260; $t120 = ($l10 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l5 + 256; $t122 = ($l7) ? 0 : $l11; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5 + 252; $t124 = $l10; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l5 + 248; $t126 = $l10; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
C1404::f1404(($l5 + 144) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, $l5);
$t127 = $l5 + 380; $t128 = $l2; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l5 + 376; $t130 = 0; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l5 + 368; $t132 = 4; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l5 + 144; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l10 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l5 + 148; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l7 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l5 + 152; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$l12 = unpack('P', $__astroCompiler_M, $t135)[1];
C1105::f1105(($l5 + 72) & 0xFFFFFFFF, $l2, 0, 0, $l6, $l9);
$t136 = $l5 + 76; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
C2734::f2734(($l5 + 368) & 0xFFFFFFFF, 5, unpack('V', $__astroCompiler_M, $t136)[1]);
do {
do {
$t137 = $l7;
if ($t137) { break 1; }
$t138 = ($l7 === $l8);
if ($t138) { break 2; }
} while (false);
C2785::f2785(($l5 + 64) & 0xFFFFFFFF, $l2, 0, 0, (int)(($l7 !== $l8)));
$t139 = $l5 + 68; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
C2734::f2734(($l5 + 368) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t139)[1]);
$t140 = $l4 + 352; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l2 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l7 === 0);
if ($t141) { break 1; }
$t142 = $l5 + 176; $t143 = 0; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255);
$t144 = $l5 + 168; $t145 = -4294967296; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l5 + 164; $t147 = $l2; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l5 + 160; $t149 = 0; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l5 + 152; $t151 = 4; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l5 + 144; $t153 = 0; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l5 + 256; $t155 = $l12; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l5 + 252; $t157 = $l7; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l5 + 248; $t159 = $l10; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
C1184::f1184(($l5 + 56) & 0xFFFFFFFF, $l2, 0, 0, ($l5 + 248) & 0xFFFFFFFF);
$t160 = $l5 + 60; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
C2773::f2773(($l5 + 48) & 0xFFFFFFFF, $l2, 0, 0, 10, unpack('V', $__astroCompiler_M, $t160)[1]);
$t161 = $l5 + 52; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
C1155::f1155(($l5 + 272) & 0xFFFFFFFF, $l2, 12, unpack('V', $__astroCompiler_M, $t161)[1]);
$t162 = C3442::f3442(($l4 + 224) & 0xFFFFFFFF, 4);
$l6 = $t162;
$t163 = $l5 + 288; $t164 = 4294967295; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l5 + 268; $t166 = $l2; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l5 + 264; $t168 = 0; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l5 + 256; $t170 = 4; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l5 + 248; $t172 = 0; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l4 + 352; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l2 = unpack('V', $__astroCompiler_M, $t173)[1];
$t174 = $l5 + 464; $t175 = 0; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = C1116::f1116($l2, 0, 0, ($l5 + 456) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, $l6);
C2734::f2734(($l5 + 368) & 0xFFFFFFFF, 19, $t176);
$t177 = $l4 + 352; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l2 = unpack('V', $__astroCompiler_M, $t177)[1];
} while (false);
C1454::f1454(($l5 + 40) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF, $l4);
$t178 = $l5 + 44; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l6 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = $l5 + 40; if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$l7 = ord($__astroCompiler_M[$t179]);
$t180 = $l5 + 256; $t181 = 0; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l5 + 248; $t183 = 4; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l4 + 352; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$t185 = $l5 + 260; $t186 = unpack('V', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
C1096::f1096(($l5 + 32) & 0xFFFFFFFF, $l2, 0, 0, $l7, $l6, ($l5 + 248) & 0xFFFFFFFF);
$t187 = $l5 + 36; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$l6 = unpack('V', $__astroCompiler_M, $t187)[1];
C1315::f1315(($l5 + 352) & 0xFFFFFFFF, $l4, 1100628, 1);
$t188 = $l4 + 352; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l2 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = $l5 + 248; $t190 = 0; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l5 + 352; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l5 + 256; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l5 + 360; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = $l5 + 264; $t196 = unpack('V', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l5 + 364; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l7 = unpack('V', $__astroCompiler_M, $t197)[1];
$t198 = $l5 + 272; $t199 = $l7; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l5 + 268; $t201 = 4294967295; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = C1020::f1020($l2, ($l5 + 248) & 0xFFFFFFFF);
C2985::f2985(($l4 + 104) & 0xFFFFFFFF, 0, $t202, 15, $l6, $l2);
$t203 = $l4 + 352; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l2 = unpack('V', $__astroCompiler_M, $t203)[1];
C1075::f1075(($l5 + 24) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, $l4);
$t204 = $l5 + 28; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l6 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = $l5 + 256; $t206 = 0; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l5 + 248; $t208 = 4; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
__st64($__astroCompiler_M, $t207, $t208);
$t209 = $l4 + 352; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = $l5 + 260; $t211 = unpack('V', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
C1096::f1096(($l5 + 16) & 0xFFFFFFFF, $l2, 0, 0, 7, $l6, ($l5 + 248) & 0xFFFFFFFF);
$t212 = $l5 + 20; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
C1395::f1395(($l5 + 8) & 0xFFFFFFFF, $l2, 0, 0, 15, unpack('V', $__astroCompiler_M, $t212)[1]);
$t213 = $l5 + 12; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
C2730::f2730(($l3 + 24) & 0xFFFFFFFF, 0, 6, unpack('V', $__astroCompiler_M, $t213)[1]);
$t214 = $l0; $t215 = 0; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l0 + 24; $t217 = $l7; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l0 + 20; $t219 = 4294967295; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l5 + 352; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 8; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l5 + 360; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 16; $t225 = unpack('V', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l5 + 368; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 28; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
$t229 = $l5 + 376; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 36; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
C20::f20(($l5 + 132) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l5 + 528) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
