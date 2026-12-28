<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6934 {
public static function f6934($l0, $l1, $l2, $l3, $l4) {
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
$l15 = 0;
$l16 = 0;
$l5 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l5 + 232; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 224; $t4 = 17179869184; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l5 + 208; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 212; $t8 = ($l1 + $l2) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = C6144::f6144(($l5 + 208) & 0xFFFFFFFF);
$l7 = $t9;
$t10 = ($l7 === 4294967295);
if ($t10) { break 2; }
do {
do {
$t11 = ($l7 >= 128);
if ($t11) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t12 = ($l7 >= 2048);
if ($t12) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t13 = $l5 + 180; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l5 + 176; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 168; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l6 = ($l8 + $l6) & 0xFFFFFFFF;
$t19 = $l5 + 172; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C6994::f6994(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, 0, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l5 + 224; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 228; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l5 + 232; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
break 2;
} while (false);
$t24 = $l5 + 168; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$t26 = $l5 + 172; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l15 = ($l3) ? 4294967296 : 0;
do {
do {
$t28 = C6144::f6144(($l5 + 168) & 0xFFFFFFFF);
$t29 = ($t28 === 96);
if ($t29) { break 1; }
C7124::f7124(($l5 + 168) & 0xFFFFFFFF, $l1, $l7);
$t30 = $l5 + 180; $t31 = $l15; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l5 + 188; $t33 = 0; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$l9 = 34;
do {
do {
do {
$t34 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 34);
$t35 = $t34;
if ($t35) { break 1; }
$l9 = 39;
$t36 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 39);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = $l5 + 180; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C7109::f7109(($l5 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1]);
$l6 = 4294967295;
$t39 = $l5 + 160; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 164; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C6996::f6996(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
$l7 = $t41;
break 2;
} while (false);
$t42 = $l5 + 216; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l5 + 208; $t45 = 17179869184; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l5 + 192; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l6;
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
$t47 = $l5 + 188; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l6 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 176; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ($l6 >= (unpack('V', $__astroCompiler_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l5 + 172; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = (((unpack('V', $__astroCompiler_M, $t50)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l8 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l8 === 92);
if ($t52) { break 1; }
$t53 = ($l8 === $l9);
if ($t53) { break 1; }
do {
$t54 = C6997::f6997($l8);
$t55 = $t54;
if ($t55) { break 1; }
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t56 = $l5 + 192; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l6 = unpack('V', $__astroCompiler_M, $t56)[1];
$l15 = ($l8 << (32 & 63)) | $l6;
break 11;
} while (false);
$t57 = ($l8 + 4294959064) & 0xFFFFFFFF;
if ($t57 === 0) { break 2; } elseif ($t57 === 1) { break 3; } else { break 1; }
} while (false);
$t58 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 92);
$l3 = $t58;
$t59 = $l5 + 188; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l8 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
$t60 = $l3;
if ($t60) { break 1; }
$t61 = $l5 + 192; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l10 = unpack('V', $__astroCompiler_M, $t61)[1];
$l6 = $l8;
break 9;
} while (false);
do {
do {
do {
do {
do {
do {
$t62 = $l5 + 176; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l11 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l8 >= $l11);
if ($t63) { break 1; }
do {
do {
$t64 = $l5 + 172; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l12 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l3 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = C6999::f6999($l3);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = C7000::f7000($l3);
$t69 = ($t68 === 0);
if ($t69) { break 2; }
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
break 13;
} while (false);
$t70 = ($l3 !== 48);
if ($t70) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t71 = ($l8 >= $l11);
if ($t71) { break 2; }
$t72 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((((unpack('V', $__astroCompiler_M, $t72)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t73) { break 2; }
} while (false);
C7001::f7001(($l5 + 152) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t74 = $l5 + 152; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) !== 1);
if ($t75) { break 4; }
do {
$t76 = $l5 + 156; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l6 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l6;
if ($t77) { break 1; }
$l8 = 4294967295;
do {
$t78 = $l5 + 188; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l5 + 176; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = ($l3 >= (unpack('V', $__astroCompiler_M, $t79)[1]));
if ($t80) { break 1; }
$t81 = $l5 + 172; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = (((unpack('V', $__astroCompiler_M, $t81)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l8 = unpack('V', $__astroCompiler_M, $t82)[1];
} while (false);
$t83 = ($l8 === 4294967295);
if ($t83) { break 1; }
$l3 = 0;
$t84 = (($l8 & 2097150) !== 56);
if ($t84) { break 4; }
} while (false);
C7001::f7001(($l5 + 88) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t85 = $l5 + 88; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = ((unpack('V', $__astroCompiler_M, $t85)[1]) === 1);
if ($t86) { break 1; }
$l3 = $l6;
break 4;
} while (false);
$t87 = $l5 + 92; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('V', $__astroCompiler_M, $t87)[1];
C7001::f7001(($l5 + 80) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t88 = $l5 + 80; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ((unpack('V', $__astroCompiler_M, $t88)[1]) !== 1);
if ($t89) { break 2; }
$t90 = ($l6 > 3);
if ($t90) { break 2; }
$t91 = $l5 + 84; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l3 = ((((($l8 << (3 & 31)) & 0xFFFFFFFF) + (($l6 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t91)[1])) & 0xFFFFFFFF;
break 3;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$l3 = 0;
break 10;
} while (false);
$l3 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t92 = $l5 + 185; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = ord($__astroCompiler_M[$t92]);
if ($t93) { break 2; }
break 8;
} while (false);
$l3 = 56;
do {
do {
$t94 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 56);
$t95 = $t94;
if ($t95) { break 1; }
$l3 = 57;
$t96 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 57);
$t97 = ($t96 === 0);
if ($t97) { break 2; }
} while (false);
$t98 = $l5 + 185; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$t99 = ((ord($__astroCompiler_M[$t98])) === 0);
if ($t99) { break 8; }
$t100 = $l5 + 180; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l6 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l5 + 192; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = C7002::f7002(1161821, 33, ($l6 + $l7) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t101)[1]) + $l6) & 0xFFFFFFFF);
$l7 = $t102;
break 6;
} while (false);
$t103 = $l5 + 192; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l10 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l5 + 188; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l13 = unpack('V', $__astroCompiler_M, $t104)[1];
do {
do {
do {
$t105 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 120);
$t106 = $t105;
if ($t106) { break 1; }
$t107 = $l5 + 192; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l10 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l5 + 188; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l13 = unpack('V', $__astroCompiler_M, $t108)[1];
break 2;
} while (false);
C7003::f7003(($l5 + 144) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t109 = $l5 + 144; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = ((unpack('V', $__astroCompiler_M, $t109)[1]) !== 1);
if ($t110) { break 1; }
$t111 = $l5 + 148; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l8 = unpack('V', $__astroCompiler_M, $t111)[1];
C7003::f7003(($l5 + 136) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t112 = $l5 + 136; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = (unpack('V', $__astroCompiler_M, $t112)[1]) & 1;
if ($t113) { break 3; }
} while (false);
$t114 = $l5 + 192; $t115 = $l10; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l5 + 188; $t117 = $l13; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
} while (false);
$t118 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 117);
$t119 = ($t118 === 0);
if ($t119) { break 5; }
$l3 = 0;
$l8 = 4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t120 = ($l8 === 0);
if ($t120) { break 8; }
$l11 = 4294967295;
do {
$t121 = $l5 + 188; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l12 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l5 + 176; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = ($l12 >= (unpack('V', $__astroCompiler_M, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l5 + 172; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = (((unpack('V', $__astroCompiler_M, $t124)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l11 = unpack('V', $__astroCompiler_M, $t125)[1];
} while (false);
do {
$t126 = C6862::f6862($l11);
$l11 = $t126;
$t127 = ($l11 === 4294967295);
if ($t127) { break 1; }
C6865::f6865(($l5 + 128) & 0xFFFFFFFF, $l11);
$t128 = $l5 + 128; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = ((unpack('V', $__astroCompiler_M, $t128)[1]) !== 1);
if ($t129) { break 1; }
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t130 = $l5 + 132; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l3 = ((unpack('V', $__astroCompiler_M, $t130)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t131 = $l5 + 192; $t132 = $l10; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l5 + 188; $t134 = $l13; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
break 5;
} while (false);
$t135 = $l5 + 140; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l3 = ((unpack('V', $__astroCompiler_M, $t135)[1]) + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = 2;
break 8;
} while (false);
$t136 = $l5 + 180; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l6 = unpack('V', $__astroCompiler_M, $t136)[1];
$t137 = $l5 + 192; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = C7002::f7002(1161800, 21, ($l6 + $l7) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t137)[1]) + $l6) & 0xFFFFFFFF);
$l7 = $t138;
break 4;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t139 = $l5 + 192; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l6 = unpack('V', $__astroCompiler_M, $t139)[1];
$l15 = $l6 | 35356170780672;
break 8;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t140 = $l5 + 192; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l6 = unpack('V', $__astroCompiler_M, $t140)[1];
$l15 = $l6 | 35360465747968;
break 7;
} while (false);
do {
do {
$t141 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 117);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
$t143 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 123);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$l3 = 0;
$t145 = $l5 + 192; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l12 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = $l5 + 188; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l10 = unpack('V', $__astroCompiler_M, $t146)[1];
$l8 = $l10;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = 4294967295;
do {
$t147 = $l5 + 176; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$t148 = ($l8 >= (unpack('V', $__astroCompiler_M, $t147)[1]));
if ($t148) { break 1; }
$t149 = $l5 + 172; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = (((unpack('V', $__astroCompiler_M, $t149)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l11 = unpack('V', $__astroCompiler_M, $t150)[1];
} while (false);
do {
$t151 = C6862::f6862($l11);
$l11 = $t151;
$t152 = ($l11 === 4294967295);
if ($t152) { break 1; }
C6865::f6865(($l5 + 120) & 0xFFFFFFFF, $l11);
$t153 = $l5 + 120; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = ((unpack('V', $__astroCompiler_M, $t153)[1]) !== 1);
if ($t154) { break 1; }
$t155 = ($l3 > 268435455);
if ($t155) { break 4; }
$t156 = $l5 + 124; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l8 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l3 = ((unpack('V', $__astroCompiler_M, $t156)[1]) + $l8) & 0xFFFFFFFF;
$t157 = ($l3 < $l8);
if ($t157) { break 4; }
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t158 = $l5 + 188; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l8 = unpack('V', $__astroCompiler_M, $t158)[1];
continue 2;
} while (false);
break;
}
$t159 = $l5 + 192; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = ((((int)(($l8 !== $l10))) | ((int)(((unpack('V', $__astroCompiler_M, $t159)[1]) !== $l12)))) !== 1);
if ($t160) { break 1; }
$t161 = ($l3 >= 1114112);
if ($t161) { break 1; }
$t162 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 125);
$t163 = $t162;
if ($t163) { break 4; }
} while (false);
$t164 = $l5 + 192; $t165 = $l7; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l5 + 188; $t167 = $l6; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$l10 = $l7;
break 6;
} while (false);
$t168 = $l5 + 192; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l8 = unpack('V', $__astroCompiler_M, $t168)[1];
$t169 = $l5 + 180; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l6 = unpack('V', $__astroCompiler_M, $t169)[1];
C6914::f6914(($l5 + 224) & 0xFFFFFFFF, 1173053, 33);
$t170 = C6881::f6881(($l5 + 224) & 0xFFFFFFFF);
$t171 = C6877::f6877($t170, ($l6 + $l7) & 0xFFFFFFFF, ($l8 + $l6) & 0xFFFFFFFF);
$l7 = $t171;
} while (false);
C292::f292(($l5 + 208) & 0xFFFFFFFF);
$l6 = 4294967295;
break 9;
} while (false);
$l8 = 1;
break 2;
} while (false);
$l8 = 0;
} while (false);
$t172 = $l5 + 192; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l6 = unpack('V', $__astroCompiler_M, $t172)[1];
$l15 = ($l3 << (32 & 63)) | $l6;
break 3;
} while (false);
$t173 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 92);
$t174 = ($t173 === 0);
if ($t174) { break 4; }
$t175 = $l5 + 188; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l8 = unpack('V', $__astroCompiler_M, $t175)[1];
$t176 = $l5 + 176; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l3 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = ($l8 >= $l3);
if ($t177) { break 4; }
$l15 = 42949672960;
do {
do {
do {
do {
do {
do {
$t178 = $l5 + 172; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l12 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l11 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = ($l11 + 4294967286) & 0xFFFFFFFF;
if ($t180 === 0) { break 5; } elseif ($t180 === 1) { break 10; } elseif ($t180 === 2) { break 10; } elseif ($t180 === 3) { break 2; } else { break 1; }
} while (false);
$t181 = ($l11 + 4294959064) & 0xFFFFFFFF;
if ($t181 === 0) { break 3; } elseif ($t181 === 1) { break 2; } else { break 9; }
} while (false);
$l15 = 55834574848;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t182 = ($l6 >= $l3);
if ($t182) { break 3; }
$t183 = (($l12 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l6 = unpack('V', $__astroCompiler_M, $t183)[1];
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$l16 = 55834574848;
$l15 = 42949672960;
$t184 = ($l6 === 10);
if ($t184) { break 3; }
break 4;
} while (false);
$l15 = 35360465747968;
break 2;
} while (false);
$l15 = 35356170780672;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$l16 = $l15;
} while (false);
$t185 = $l5 + 192; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l6 = unpack('V', $__astroCompiler_M, $t185)[1];
$l15 = $l16 | $l6;
} while (false);
$l8 = 0;
} while (false);
$t186 = $l5 + 236; $t187 = $l8; if ($t186 < 0 || $t186 + 1 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255);
$t188 = $l5 + 228; $t189 = $l15; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
$t190 = $l5 + 224; $t191 = $l7; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l5 + 180; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l5 + 184; if ($t193 < 0 || $t193 + 1 > $__astroCompiler_N) __oob($t193);
C6994::f6994(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t192)[1], ord($__astroCompiler_M[$t193]));
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l5 + 192; $t195 = $l10; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l5 + 188; $t197 = $l6; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$l6 = 4294967295;
$t198 = $l5 + 212; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l7 = unpack('V', $__astroCompiler_M, $t198)[1];
$t199 = $l5 + 208; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l8 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = ($l8 === 4294967295);
if ($t200) { break 1; }
$t201 = $l5 + 216; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$t202 = $l5 + 204; $t203 = unpack('V', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l5 + 200; $t205 = $l7; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l5 + 196; $t207 = $l8; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
do {
$t208 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, $l9);
$t209 = $t208;
if ($t209) { break 1; }
$t210 = $l5 + 192; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l5 + 180; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
C7109::f7109(($l5 + 112) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t210)[1]) + (unpack('V', $__astroCompiler_M, $t211)[1])) & 0xFFFFFFFF);
$t212 = $l5 + 112; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$t213 = $l5 + 116; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = C6996::f6996(unpack('V', $__astroCompiler_M, $t212)[1], unpack('V', $__astroCompiler_M, $t213)[1]);
$l7 = $t214;
C292::f292(($l5 + 196) & 0xFFFFFFFF);
$l6 = 4294967295;
break 2;
} while (false);
$t215 = $l5 + 192; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l7 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = $l5 + 180; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l8 = unpack('V', $__astroCompiler_M, $t216)[1];
do {
$t217 = $l5 + 188; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = $l5 + 176; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$t219 = ((unpack('V', $__astroCompiler_M, $t217)[1]) < (unpack('V', $__astroCompiler_M, $t218)[1]));
if ($t219) { break 1; }
C7111::f7111(($l5 + 104) & 0xFFFFFFFF, $l8, $l7);
$t220 = $l5 + 204; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$l8 = unpack('V', $__astroCompiler_M, $t220)[1];
$t221 = $l5 + 200; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l7 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = $l5 + 196; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l6 = unpack('V', $__astroCompiler_M, $t222)[1];
break 3;
} while (false);
C7109::f7109(($l5 + 96) & 0xFFFFFFFF, ($l7 + $l8) & 0xFFFFFFFF);
$t223 = $l5 + 96; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$t224 = $l5 + 100; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$t225 = C6996::f6996(unpack('V', $__astroCompiler_M, $t223)[1], unpack('V', $__astroCompiler_M, $t224)[1]);
$l7 = $t225;
C292::f292(($l5 + 196) & 0xFFFFFFFF);
} while (false);
} while (false);
C6908::f6908(($l5 + 168) & 0xFFFFFFFF);
$t226 = ($l6 !== 4294967295);
if ($t226) { break 3; }
$t227 = $l0; $t228 = 4294967295; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
break 2;
} while (false);
C7124::f7124(($l5 + 168) & 0xFFFFFFFF, $l1, $l7);
$t229 = $l5 + 180; $t230 = $l15; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
$t231 = $l5 + 188; $t232 = 0; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
__st64($__astroCompiler_M, $t231, $t232);
do {
do {
do {
$t233 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 96);
$t234 = $t233;
if ($t234) { break 1; }
$t235 = $l5 + 180; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
C7109::f7109(($l5 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t235)[1]);
$l6 = 4294967295;
$t236 = $l5 + 72; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$t237 = $l5 + 76; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$t238 = C7004::f7004(unpack('V', $__astroCompiler_M, $t236)[1], unpack('V', $__astroCompiler_M, $t237)[1]);
$l7 = $t238;
break 2;
} while (false);
$t239 = $l5 + 216; $t240 = 0; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l5 + 208; $t242 = 17179869184; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t243 = $l5 + 192; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l8 = unpack('V', $__astroCompiler_M, $t243)[1];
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
do {
$t244 = $l5 + 188; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$l7 = unpack('V', $__astroCompiler_M, $t244)[1];
$t245 = $l5 + 176; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l6 = unpack('V', $__astroCompiler_M, $t245)[1];
$t246 = ($l7 >= $l6);
if ($t246) { break 1; }
$t247 = $l5 + 172; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l3 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$t249 = ((unpack('V', $__astroCompiler_M, $t248)[1]) !== 36);
if ($t249) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t250 = ($l7 >= $l6);
if ($t250) { break 2; }
$t251 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$t252 = ((unpack('V', $__astroCompiler_M, $t251)[1]) !== 123);
if ($t252) { break 2; }
} while (false);
$t253 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 92);
$l7 = $t253;
$t254 = $l5 + 188; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$l6 = unpack('V', $__astroCompiler_M, $t254)[1];
$t255 = ($l7 === 0);
if ($t255) { break 8; }
do {
$t256 = $l5 + 176; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l3 = unpack('V', $__astroCompiler_M, $t256)[1];
$t257 = ($l6 >= $l3);
if ($t257) { break 1; }
do {
do {
$t258 = $l5 + 172; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$l11 = unpack('V', $__astroCompiler_M, $t258)[1];
$t259 = (($l11 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l7 = unpack('V', $__astroCompiler_M, $t259)[1];
$t260 = C6999::f6999($l7);
$t261 = $t260;
if ($t261) { break 1; }
$t262 = C7000::f7000($l7);
$t263 = ($t262 === 0);
if ($t263) { break 2; }
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$l3 = 0;
break 7;
} while (false);
$t264 = ($l7 !== 48);
if ($t264) { break 1; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t265 = ($l7 >= $l3);
if ($t265) { break 3; }
$t266 = (($l11 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$t267 = ((((unpack('V', $__astroCompiler_M, $t266)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t267) { break 3; }
} while (false);
do {
$t268 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 120);
$t269 = ($t268 === 0);
if ($t269) { break 1; }
C7003::f7003(($l5 + 16) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t270 = $l5 + 16; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$l7 = unpack('V', $__astroCompiler_M, $t270)[1];
$t271 = $l5 + 20; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$l6 = unpack('V', $__astroCompiler_M, $t271)[1];
C7003::f7003(($l5 + 8) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
do {
$t272 = ($l7 !== 1);
if ($t272) { break 1; }
$t273 = $l5 + 8; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$t274 = (unpack('V', $__astroCompiler_M, $t273)[1]) & 1;
if ($t274) { break 2; }
} while (false);
$t275 = $l5 + 192; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$l7 = unpack('V', $__astroCompiler_M, $t275)[1];
$t276 = $l5 + 180; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$l6 = unpack('V', $__astroCompiler_M, $t276)[1];
C6914::f6914(($l5 + 224) & 0xFFFFFFFF, 1173147, 27);
$t277 = C6881::f6881(($l5 + 224) & 0xFFFFFFFF);
$l7 = ($l7 + $l6) & 0xFFFFFFFF;
$t278 = C6877::f6877($t277, $l7, $l7);
$l7 = $t278;
break 11;
} while (false);
$t279 = $l5 + 12; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l7 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t279)[1])) & 0xFFFFFFFF;
$l3 = 2;
break 6;
} while (false);
$t280 = $l5 + 192; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l9 = unpack('V', $__astroCompiler_M, $t280)[1];
$t281 = $l5 + 188; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$l6 = unpack('V', $__astroCompiler_M, $t281)[1];
$t282 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 117);
$t283 = ($t282 === 0);
if ($t283) { break 3; }
$l7 = 0;
$l3 = 4;
$t284 = $l5 + 192; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$l14 = unpack('V', $__astroCompiler_M, $t284)[1];
$t285 = $l5 + 188; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$l13 = unpack('V', $__astroCompiler_M, $t285)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t286 = ($l3 === 0);
if ($t286) { break 5; }
$l11 = 4294967295;
do {
$t287 = $l5 + 188; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$l12 = unpack('V', $__astroCompiler_M, $t287)[1];
$t288 = $l5 + 176; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$l10 = unpack('V', $__astroCompiler_M, $t288)[1];
$t289 = ($l12 >= $l10);
if ($t289) { break 1; }
$t290 = $l5 + 172; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$t291 = (((unpack('V', $__astroCompiler_M, $t290)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$l11 = unpack('V', $__astroCompiler_M, $t291)[1];
} while (false);
do {
$t292 = C6862::f6862($l11);
$l11 = $t292;
$t293 = ($l11 === 4294967295);
if ($t293) { break 1; }
C6865::f6865(($l5 + 64) & 0xFFFFFFFF, $l11);
$t294 = $l5 + 64; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$t295 = ((unpack('V', $__astroCompiler_M, $t294)[1]) !== 1);
if ($t295) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t296 = $l5 + 68; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$l7 = ((unpack('V', $__astroCompiler_M, $t296)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t297 = $l5 + 192; $t298 = $l14; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l5 + 188; $t300 = $l13; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
do {
$t301 = ($l13 >= $l10);
if ($t301) { break 1; }
$t302 = $l5 + 172; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$t303 = (((unpack('V', $__astroCompiler_M, $t302)[1]) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$t304 = ((unpack('V', $__astroCompiler_M, $t303)[1]) !== 123);
if ($t304) { break 1; }
$t305 = $l5 + 192; $t306 = $l9; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$__astroCompiler_M[$t305] = chr($t306 & 255); $__astroCompiler_M[$t305 + 1] = chr(($t306 >> 8) & 255); $__astroCompiler_M[$t305 + 2] = chr(($t306 >> 16) & 255); $__astroCompiler_M[$t305 + 3] = chr(($t306 >> 24) & 255);
$t307 = $l5 + 188; $t308 = $l6; if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$__astroCompiler_M[$t307] = chr($t308 & 255); $__astroCompiler_M[$t307 + 1] = chr(($t308 >> 8) & 255); $__astroCompiler_M[$t307 + 2] = chr(($t308 >> 16) & 255); $__astroCompiler_M[$t307 + 3] = chr(($t308 >> 24) & 255);
break 4;
} while (false);
$t309 = $l5 + 180; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$l7 = unpack('V', $__astroCompiler_M, $t309)[1];
$t310 = C7005::f7005(($l7 + $l8) & 0xFFFFFFFF, ($l7 + $l14) & 0xFFFFFFFF);
$l7 = $t310;
break 9;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t311 = $l5 + 192; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$l15 = (unpack('V', $__astroCompiler_M, $t311)[1]) | 154618822656;
break 9;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$l7 = 0;
$l3 = 0;
break 3;
} while (false);
do {
$t312 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 117);
$t313 = $t312;
if ($t313) { break 1; }
$t314 = $l5 + 192; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$l9 = unpack('V', $__astroCompiler_M, $t314)[1];
$t315 = $l5 + 188; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$l6 = unpack('V', $__astroCompiler_M, $t315)[1];
break 4;
} while (false);
do {
$t316 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 123);
$t317 = $t316;
if ($t317) { break 1; }
$t318 = $l5 + 192; $t319 = $l9; if ($t318 < 0 || $t318 + 4 > $__astroCompiler_N) __oob($t318);
$__astroCompiler_M[$t318] = chr($t319 & 255); $__astroCompiler_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroCompiler_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroCompiler_M[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l5 + 188; $t321 = $l6; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$__astroCompiler_M[$t320] = chr($t321 & 255); $__astroCompiler_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroCompiler_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroCompiler_M[$t320 + 3] = chr(($t321 >> 24) & 255);
break 4;
} while (false);
C7006::f7006(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, $l8);
$t322 = $l5 + 224; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$l7 = unpack('V', $__astroCompiler_M, $t322)[1];
$t323 = ($l7 === 2);
if ($t323) { break 4; }
do {
do {
$t324 = ($l7 !== 1);
if ($t324) { break 1; }
$t325 = $l5 + 228; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$l7 = unpack('V', $__astroCompiler_M, $t325)[1];
$t326 = ($l7 < 1114112);
if ($t326) { break 2; }
} while (false);
$t327 = $l5 + 180; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$l7 = unpack('V', $__astroCompiler_M, $t327)[1];
$t328 = $l5 + 192; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = C7005::f7005(($l7 + $l8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t328)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t329;
break 7;
} while (false);
$t330 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 125);
$t331 = $t330;
if ($t331) { break 1; }
$t332 = $l5 + 180; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$l7 = unpack('V', $__astroCompiler_M, $t332)[1];
$t333 = $l5 + 192; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$t334 = C7005::f7005(($l7 + $l8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t333)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t334;
break 6;
} while (false);
$l3 = 1;
} while (false);
$t335 = $l5 + 192; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t335)[1]);
break 6;
} while (false);
$t336 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 48);
$l3 = $t336;
$t337 = $l5 + 188; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$l7 = unpack('V', $__astroCompiler_M, $t337)[1];
do {
do {
do {
do {
$t338 = $l3;
if ($t338) { break 1; }
$t339 = $l5 + 176; if ($t339 < 0 || $t339 + 4 > $__astroCompiler_N) __oob($t339);
$l3 = unpack('V', $__astroCompiler_M, $t339)[1];
break 2;
} while (false);
do {
do {
$t340 = $l5 + 176; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$l3 = unpack('V', $__astroCompiler_M, $t340)[1];
$t341 = ($l7 >= $l3);
if ($t341) { break 1; }
$t342 = $l5 + 172; if ($t342 < 0 || $t342 + 4 > $__astroCompiler_N) __oob($t342);
$t343 = (((unpack('V', $__astroCompiler_M, $t342)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$l7 = unpack('V', $__astroCompiler_M, $t343)[1];
$t344 = ((($l7 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t344) { break 2; }
} while (false);
$t345 = $l5 + 192; $t346 = $l9; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
$__astroCompiler_M[$t345] = chr($t346 & 255); $__astroCompiler_M[$t345 + 1] = chr(($t346 >> 8) & 255); $__astroCompiler_M[$t345 + 2] = chr(($t346 >> 16) & 255); $__astroCompiler_M[$t345 + 3] = chr(($t346 >> 24) & 255);
$t347 = $l5 + 188; $t348 = $l6; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$__astroCompiler_M[$t347] = chr($t348 & 255); $__astroCompiler_M[$t347 + 1] = chr(($t348 >> 8) & 255); $__astroCompiler_M[$t347 + 2] = chr(($t348 >> 16) & 255); $__astroCompiler_M[$t347 + 3] = chr(($t348 >> 24) & 255);
$l7 = $l6;
break 2;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$t349 = ($l7 >= $l3);
if ($t349) { break 1; }
$t350 = $l5 + 172; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$t351 = (((unpack('V', $__astroCompiler_M, $t350)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$l7 = unpack('V', $__astroCompiler_M, $t351)[1];
$t352 = ((($l7 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t352) { break 2; }
} while (false);
$t353 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 120);
$t354 = $t353;
if ($t354) { break 2; }
$t355 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 117);
$t356 = $t355;
if ($t356) { break 3; }
$t357 = $l5 + 188; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
$l6 = unpack('V', $__astroCompiler_M, $t357)[1];
break 7;
} while (false);
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
$t358 = $l5 + 192; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
C7006::f7006(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t358)[1]);
$l7 = 120;
$t359 = $l5 + 224; if ($t359 < 0 || $t359 + 4 > $__astroCompiler_N) __oob($t359);
$t360 = unpack('V', $__astroCompiler_M, $t359)[1];
if ($t360 === 0) { break 2; } elseif ($t360 === 1) { break 3; } elseif ($t360 === 2) { break 4; } else { break 3; }
} while (false);
$t361 = $l5 + 192; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$l7 = unpack('V', $__astroCompiler_M, $t361)[1];
do {
$t362 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 123);
$t363 = $t362;
if ($t363) { break 1; }
$l3 = 4;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t364 = ($l3 === 0);
if ($t364) { break 2; }
$l7 = 117;
$t365 = $l5 + 188; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$l11 = unpack('V', $__astroCompiler_M, $t365)[1];
$t366 = $l5 + 176; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$t367 = ($l11 >= (unpack('V', $__astroCompiler_M, $t366)[1]));
if ($t367) { break 4; }
$t368 = $l5 + 172; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$t369 = (((unpack('V', $__astroCompiler_M, $t368)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$t370 = $l5 + 220; $t371 = unpack('V', $__astroCompiler_M, $t369)[1]; if ($t370 < 0 || $t370 + 4 > $__astroCompiler_N) __oob($t370);
$__astroCompiler_M[$t370] = chr($t371 & 255); $__astroCompiler_M[$t370 + 1] = chr(($t371 >> 8) & 255); $__astroCompiler_M[$t370 + 2] = chr(($t371 >> 16) & 255); $__astroCompiler_M[$t370 + 3] = chr(($t371 >> 24) & 255);
$t372 = C6863::f6863(($l5 + 220) & 0xFFFFFFFF);
$t373 = ($t372 === 0);
if ($t373) { break 4; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t374 = $l5 + 188; if ($t374 < 0 || $t374 + 4 > $__astroCompiler_N) __oob($t374);
$l7 = unpack('V', $__astroCompiler_M, $t374)[1];
$t375 = $l5 + 176; if ($t375 < 0 || $t375 + 4 > $__astroCompiler_N) __oob($t375);
$t376 = ($l7 >= (unpack('V', $__astroCompiler_M, $t375)[1]));
if ($t376) { break 3; }
$t377 = $l5 + 172; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$t378 = (((unpack('V', $__astroCompiler_M, $t377)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t378 < 0 || $t378 + 4 > $__astroCompiler_N) __oob($t378);
$t379 = $l5 + 220; $t380 = unpack('V', $__astroCompiler_M, $t378)[1]; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$__astroCompiler_M[$t379] = chr($t380 & 255); $__astroCompiler_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroCompiler_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroCompiler_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = C6863::f6863(($l5 + 220) & 0xFFFFFFFF);
break 3;
} while (false);
C7006::f7006(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, $l7);
$l7 = 117;
do {
$t382 = $l5 + 224; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$t383 = unpack('V', $__astroCompiler_M, $t382)[1];
if ($t383 === 0) { break 2; } elseif ($t383 === 1) { break 1; } elseif ($t383 === 2) { break 4; } else { break 1; }
} while (false);
$t384 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 125);
$t385 = $t384;
if ($t385) { break 2; }
} while (false);
$t386 = $l5 + 192; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t386)[1]);
break 5;
} while (false);
$t387 = $l5 + 192; $t388 = $l9; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$__astroCompiler_M[$t387] = chr($t388 & 255); $__astroCompiler_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroCompiler_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroCompiler_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l5 + 188; $t390 = $l6; if ($t389 < 0 || $t389 + 4 > $__astroCompiler_N) __oob($t389);
$__astroCompiler_M[$t389] = chr($t390 & 255); $__astroCompiler_M[$t389 + 1] = chr(($t390 >> 8) & 255); $__astroCompiler_M[$t389 + 2] = chr(($t390 >> 16) & 255); $__astroCompiler_M[$t389 + 3] = chr(($t390 >> 24) & 255);
break 2;
} while (false);
$t391 = $l5 + 228; if ($t391 < 0 || $t391 + 4 > $__astroCompiler_N) __oob($t391);
$l7 = unpack('V', $__astroCompiler_M, $t391)[1];
break 2;
} while (false);
$t392 = $l5 + 192; if ($t392 < 0 || $t392 + 4 > $__astroCompiler_N) __oob($t392);
$l7 = unpack('V', $__astroCompiler_M, $t392)[1];
do {
$t393 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 92);
$t394 = ($t393 === 0);
if ($t394) { break 1; }
C7007::f7007(($l5 + 56) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t395 = $l5 + 56; if ($t395 < 0 || $t395 + 4 > $__astroCompiler_N) __oob($t395);
$t396 = (((unpack('V', $__astroCompiler_M, $t395)[1]) & 1) === 0);
if ($t396) { break 1; }
$t397 = $l5 + 60; if ($t397 < 0 || $t397 + 4 > $__astroCompiler_N) __oob($t397);
$t398 = $l5 + 192; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$l15 = (((unpack('V', $__astroCompiler_M, $t397)[1])) << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t398)[1]);
break 3;
} while (false);
$t399 = $l5 + 192; $t400 = $l7; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$__astroCompiler_M[$t399] = chr($t400 & 255); $__astroCompiler_M[$t399 + 1] = chr(($t400 >> 8) & 255); $__astroCompiler_M[$t399 + 2] = chr(($t400 >> 16) & 255); $__astroCompiler_M[$t399 + 3] = chr(($t400 >> 24) & 255);
$t401 = $l5 + 188; $t402 = $l6; if ($t401 < 0 || $t401 + 4 > $__astroCompiler_N) __oob($t401);
$__astroCompiler_M[$t401] = chr($t402 & 255); $__astroCompiler_M[$t401 + 1] = chr(($t402 >> 8) & 255); $__astroCompiler_M[$t401 + 2] = chr(($t402 >> 16) & 255); $__astroCompiler_M[$t401 + 3] = chr(($t402 >> 24) & 255);
C7007::f7007(($l5 + 48) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t403 = $l5 + 48; if ($t403 < 0 || $t403 + 4 > $__astroCompiler_N) __oob($t403);
$t404 = ((unpack('V', $__astroCompiler_M, $t403)[1]) !== 1);
if ($t404) { break 1; }
$t405 = $l5 + 52; if ($t405 < 0 || $t405 + 4 > $__astroCompiler_N) __oob($t405);
$t406 = $l5 + 192; if ($t406 < 0 || $t406 + 4 > $__astroCompiler_N) __oob($t406);
$l15 = (((unpack('V', $__astroCompiler_M, $t405)[1])) << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t406)[1]);
break 3;
} while (false);
$t407 = $l5 + 188; if ($t407 < 0 || $t407 + 4 > $__astroCompiler_N) __oob($t407);
$l7 = unpack('V', $__astroCompiler_M, $t407)[1];
$t408 = $l5 + 176; if ($t408 < 0 || $t408 + 4 > $__astroCompiler_N) __oob($t408);
$t409 = ($l7 >= (unpack('V', $__astroCompiler_M, $t408)[1]));
if ($t409) { break 5; }
do {
do {
$t410 = $l5 + 172; if ($t410 < 0 || $t410 + 4 > $__astroCompiler_N) __oob($t410);
$t411 = (((unpack('V', $__astroCompiler_M, $t410)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t411 < 0 || $t411 + 4 > $__astroCompiler_N) __oob($t411);
$l7 = unpack('V', $__astroCompiler_M, $t411)[1];
$t412 = ($l7 + 4294967204) & 0xFFFFFFFF;
if ($t412 === 0) { break 7; } elseif ($t412 === 1) { break 2; } elseif ($t412 === 2) { break 2; } elseif ($t412 === 3) { break 2; } elseif ($t412 === 4) { break 7; } else { break 1; }
} while (false);
$t413 = ($l7 !== 36);
if ($t413) { break 1; }
$t414 = $l5 + 192; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$l6 = unpack('V', $__astroCompiler_M, $t414)[1];
$t415 = $l5 + 180; if ($t415 < 0 || $t415 + 4 > $__astroCompiler_N) __oob($t415);
$l7 = unpack('V', $__astroCompiler_M, $t415)[1];
C6914::f6914(($l5 + 224) & 0xFFFFFFFF, 1173174, 51);
$t416 = C6881::f6881(($l5 + 224) & 0xFFFFFFFF);
$t417 = C6877::f6877($t416, ($l7 + $l8) & 0xFFFFFFFF, ($l6 + $l7) & 0xFFFFFFFF);
$l7 = $t417;
break 2;
} while (false);
$t418 = C6997::f6997($l7);
$t419 = $t418;
if ($t419) { break 5; }
C6998::f6998(($l5 + 168) & 0xFFFFFFFF);
$t420 = $l5 + 192; if ($t420 < 0 || $t420 + 4 > $__astroCompiler_N) __oob($t420);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t420)[1]);
break 2;
} while (false);
C292::f292(($l5 + 208) & 0xFFFFFFFF);
$l6 = 4294967295;
break 5;
} while (false);
$l3 = 0;
} while (false);
$t421 = $l5 + 184; if ($t421 < 0 || $t421 + 1 > $__astroCompiler_N) __oob($t421);
$l11 = ord($__astroCompiler_M[$t421]);
$t422 = $l5 + 180; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$l7 = unpack('V', $__astroCompiler_M, $t422)[1];
$l6 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$t423 = $l5 + 220; $t424 = $l6; if ($t423 < 0 || $t423 + 4 > $__astroCompiler_N) __oob($t423);
$__astroCompiler_M[$t423] = chr($t424 & 255); $__astroCompiler_M[$t423 + 1] = chr(($t424 >> 8) & 255); $__astroCompiler_M[$t423 + 2] = chr(($t424 >> 16) & 255); $__astroCompiler_M[$t423 + 3] = chr(($t424 >> 24) & 255);
$l8 = ($l7 + $l8) & 0xFFFFFFFF;
$l7 = ($l7 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
$t425 = $l11;
if ($t425) { break 1; }
$t426 = C6894::f6894(1161788, ($l5 + 220) & 0xFFFFFFFF);
$t427 = ($t426 === 0);
if ($t427) { break 2; }
} while (false);
$t428 = $l5 + 236; $t429 = $l3; if ($t428 < 0 || $t428 + 1 > $__astroCompiler_N) __oob($t428);
$__astroCompiler_M[$t428] = chr($t429 & 255);
$t430 = $l5 + 232; $t431 = $l6; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
$__astroCompiler_M[$t430] = chr($t431 & 255); $__astroCompiler_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroCompiler_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroCompiler_M[$t430 + 3] = chr(($t431 >> 24) & 255);
$t432 = $l5 + 228; $t433 = $l7; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$__astroCompiler_M[$t432] = chr($t433 & 255); $__astroCompiler_M[$t432 + 1] = chr(($t433 >> 8) & 255); $__astroCompiler_M[$t432 + 2] = chr(($t433 >> 16) & 255); $__astroCompiler_M[$t432 + 3] = chr(($t433 >> 24) & 255);
$t434 = $l5 + 224; $t435 = $l8; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$__astroCompiler_M[$t434] = chr($t435 & 255); $__astroCompiler_M[$t434 + 1] = chr(($t435 >> 8) & 255); $__astroCompiler_M[$t434 + 2] = chr(($t435 >> 16) & 255); $__astroCompiler_M[$t434 + 3] = chr(($t435 >> 24) & 255);
C7008::f7008(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
continue 2;
} while (false);
$t436 = $l5 + 236; $t437 = $l3; if ($t436 < 0 || $t436 + 1 > $__astroCompiler_N) __oob($t436);
$__astroCompiler_M[$t436] = chr($t437 & 255);
$t438 = $l5 + 228; $t439 = $l7; if ($t438 < 0 || $t438 + 4 > $__astroCompiler_N) __oob($t438);
$__astroCompiler_M[$t438] = chr($t439 & 255); $__astroCompiler_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroCompiler_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroCompiler_M[$t438 + 3] = chr(($t439 >> 24) & 255);
$t440 = $l5 + 224; $t441 = $l8; if ($t440 < 0 || $t440 + 4 > $__astroCompiler_N) __oob($t440);
$__astroCompiler_M[$t440] = chr($t441 & 255); $__astroCompiler_M[$t440 + 1] = chr(($t441 >> 8) & 255); $__astroCompiler_M[$t440 + 2] = chr(($t441 >> 16) & 255); $__astroCompiler_M[$t440 + 3] = chr(($t441 >> 24) & 255);
$t442 = $l5 + 232; $t443 = (((($l6 + 4294901760) & 0xFFFFFFFF) >> (10 & 31)) + 55296) & 0xFFFFFFFF; if ($t442 < 0 || $t442 + 4 > $__astroCompiler_N) __oob($t442);
$__astroCompiler_M[$t442] = chr($t443 & 255); $__astroCompiler_M[$t442 + 1] = chr(($t443 >> 8) & 255); $__astroCompiler_M[$t442 + 2] = chr(($t443 >> 16) & 255); $__astroCompiler_M[$t442 + 3] = chr(($t443 >> 24) & 255);
C7008::f7008(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$t444 = $l5 + 236; $t445 = $l3; if ($t444 < 0 || $t444 + 1 > $__astroCompiler_N) __oob($t444);
$__astroCompiler_M[$t444] = chr($t445 & 255);
$t446 = $l5 + 232; $t447 = ($l6 & 1023) | 56320; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$__astroCompiler_M[$t446] = chr($t447 & 255); $__astroCompiler_M[$t446 + 1] = chr(($t447 >> 8) & 255); $__astroCompiler_M[$t446 + 2] = chr(($t447 >> 16) & 255); $__astroCompiler_M[$t446 + 3] = chr(($t447 >> 24) & 255);
$t448 = $l5 + 228; $t449 = $l7; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$__astroCompiler_M[$t448] = chr($t449 & 255); $__astroCompiler_M[$t448 + 1] = chr(($t449 >> 8) & 255); $__astroCompiler_M[$t448 + 2] = chr(($t449 >> 16) & 255); $__astroCompiler_M[$t448 + 3] = chr(($t449 >> 24) & 255);
$t450 = $l5 + 224; $t451 = $l8; if ($t450 < 0 || $t450 + 4 > $__astroCompiler_N) __oob($t450);
$__astroCompiler_M[$t450] = chr($t451 & 255); $__astroCompiler_M[$t450 + 1] = chr(($t451 >> 8) & 255); $__astroCompiler_M[$t450 + 2] = chr(($t451 >> 16) & 255); $__astroCompiler_M[$t450 + 3] = chr(($t451 >> 24) & 255);
C7008::f7008(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967295;
$t452 = $l5 + 212; if ($t452 < 0 || $t452 + 4 > $__astroCompiler_N) __oob($t452);
$l7 = unpack('V', $__astroCompiler_M, $t452)[1];
$t453 = $l5 + 208; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$l8 = unpack('V', $__astroCompiler_M, $t453)[1];
$t454 = ($l8 === 4294967295);
if ($t454) { break 1; }
$t455 = $l5 + 216; if ($t455 < 0 || $t455 + 4 > $__astroCompiler_N) __oob($t455);
$t456 = $l5 + 204; $t457 = unpack('V', $__astroCompiler_M, $t455)[1]; if ($t456 < 0 || $t456 + 4 > $__astroCompiler_N) __oob($t456);
$__astroCompiler_M[$t456] = chr($t457 & 255); $__astroCompiler_M[$t456 + 1] = chr(($t457 >> 8) & 255); $__astroCompiler_M[$t456 + 2] = chr(($t457 >> 16) & 255); $__astroCompiler_M[$t456 + 3] = chr(($t457 >> 24) & 255);
$t458 = $l5 + 200; $t459 = $l7; if ($t458 < 0 || $t458 + 4 > $__astroCompiler_N) __oob($t458);
$__astroCompiler_M[$t458] = chr($t459 & 255); $__astroCompiler_M[$t458 + 1] = chr(($t459 >> 8) & 255); $__astroCompiler_M[$t458 + 2] = chr(($t459 >> 16) & 255); $__astroCompiler_M[$t458 + 3] = chr(($t459 >> 24) & 255);
$t460 = $l5 + 196; $t461 = $l8; if ($t460 < 0 || $t460 + 4 > $__astroCompiler_N) __oob($t460);
$__astroCompiler_M[$t460] = chr($t461 & 255); $__astroCompiler_M[$t460 + 1] = chr(($t461 >> 8) & 255); $__astroCompiler_M[$t460 + 2] = chr(($t461 >> 16) & 255); $__astroCompiler_M[$t460 + 3] = chr(($t461 >> 24) & 255);
do {
$t462 = C6995::f6995(($l5 + 168) & 0xFFFFFFFF, 96);
$t463 = $t462;
if ($t463) { break 1; }
$t464 = $l5 + 192; if ($t464 < 0 || $t464 + 4 > $__astroCompiler_N) __oob($t464);
$t465 = $l5 + 180; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
C7109::f7109(($l5 + 40) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t464)[1]) + (unpack('V', $__astroCompiler_M, $t465)[1])) & 0xFFFFFFFF);
$t466 = $l5 + 40; if ($t466 < 0 || $t466 + 4 > $__astroCompiler_N) __oob($t466);
$t467 = $l5 + 44; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$t468 = C7004::f7004(unpack('V', $__astroCompiler_M, $t466)[1], unpack('V', $__astroCompiler_M, $t467)[1]);
$l7 = $t468;
C292::f292(($l5 + 196) & 0xFFFFFFFF);
$l6 = 4294967295;
break 2;
} while (false);
$t469 = $l5 + 192; if ($t469 < 0 || $t469 + 4 > $__astroCompiler_N) __oob($t469);
$l7 = unpack('V', $__astroCompiler_M, $t469)[1];
$t470 = $l5 + 180; if ($t470 < 0 || $t470 + 4 > $__astroCompiler_N) __oob($t470);
$l8 = unpack('V', $__astroCompiler_M, $t470)[1];
do {
$t471 = $l5 + 188; if ($t471 < 0 || $t471 + 4 > $__astroCompiler_N) __oob($t471);
$t472 = $l5 + 176; if ($t472 < 0 || $t472 + 4 > $__astroCompiler_N) __oob($t472);
$t473 = ((unpack('V', $__astroCompiler_M, $t471)[1]) < (unpack('V', $__astroCompiler_M, $t472)[1]));
if ($t473) { break 1; }
C7111::f7111(($l5 + 32) & 0xFFFFFFFF, $l8, $l7);
$t474 = $l5 + 204; if ($t474 < 0 || $t474 + 4 > $__astroCompiler_N) __oob($t474);
$l8 = unpack('V', $__astroCompiler_M, $t474)[1];
$t475 = $l5 + 200; if ($t475 < 0 || $t475 + 4 > $__astroCompiler_N) __oob($t475);
$l7 = unpack('V', $__astroCompiler_M, $t475)[1];
$t476 = $l5 + 196; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$l6 = unpack('V', $__astroCompiler_M, $t476)[1];
break 3;
} while (false);
C7109::f7109(($l5 + 24) & 0xFFFFFFFF, ($l7 + $l8) & 0xFFFFFFFF);
$t477 = $l5 + 24; if ($t477 < 0 || $t477 + 4 > $__astroCompiler_N) __oob($t477);
$t478 = $l5 + 28; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$t479 = C7004::f7004(unpack('V', $__astroCompiler_M, $t477)[1], unpack('V', $__astroCompiler_M, $t478)[1]);
$l7 = $t479;
C292::f292(($l5 + 196) & 0xFFFFFFFF);
} while (false);
} while (false);
C6908::f6908(($l5 + 168) & 0xFFFFFFFF);
$t480 = ($l6 !== 4294967295);
if ($t480) { break 2; }
$t481 = $l0; $t482 = 4294967295; if ($t481 < 0 || $t481 + 4 > $__astroCompiler_N) __oob($t481);
$__astroCompiler_M[$t481] = chr($t482 & 255); $__astroCompiler_M[$t481 + 1] = chr(($t482 >> 8) & 255); $__astroCompiler_M[$t481 + 2] = chr(($t482 >> 16) & 255); $__astroCompiler_M[$t481 + 3] = chr(($t482 >> 24) & 255);
} while (false);
$t483 = $l0 + 4; $t484 = $l7; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
$__astroCompiler_M[$t483] = chr($t484 & 255); $__astroCompiler_M[$t483 + 1] = chr(($t484 >> 8) & 255); $__astroCompiler_M[$t483 + 2] = chr(($t484 >> 16) & 255); $__astroCompiler_M[$t483 + 3] = chr(($t484 >> 24) & 255);
break 2;
} while (false);
$t485 = $l0 + 24; $t486 = $l4; if ($t485 < 0 || $t485 + 4 > $__astroCompiler_N) __oob($t485);
$__astroCompiler_M[$t485] = chr($t486 & 255); $__astroCompiler_M[$t485 + 1] = chr(($t486 >> 8) & 255); $__astroCompiler_M[$t485 + 2] = chr(($t486 >> 16) & 255); $__astroCompiler_M[$t485 + 3] = chr(($t486 >> 24) & 255);
$t487 = $l0 + 20; $t488 = 0; if ($t487 < 0 || $t487 + 4 > $__astroCompiler_N) __oob($t487);
$__astroCompiler_M[$t487] = chr($t488 & 255); $__astroCompiler_M[$t487 + 1] = chr(($t488 >> 8) & 255); $__astroCompiler_M[$t487 + 2] = chr(($t488 >> 16) & 255); $__astroCompiler_M[$t487 + 3] = chr(($t488 >> 24) & 255);
$t489 = $l0 + 16; $t490 = $l2; if ($t489 < 0 || $t489 + 4 > $__astroCompiler_N) __oob($t489);
$__astroCompiler_M[$t489] = chr($t490 & 255); $__astroCompiler_M[$t489 + 1] = chr(($t490 >> 8) & 255); $__astroCompiler_M[$t489 + 2] = chr(($t490 >> 16) & 255); $__astroCompiler_M[$t489 + 3] = chr(($t490 >> 24) & 255);
$t491 = $l0 + 12; $t492 = $l1; if ($t491 < 0 || $t491 + 4 > $__astroCompiler_N) __oob($t491);
$__astroCompiler_M[$t491] = chr($t492 & 255); $__astroCompiler_M[$t491 + 1] = chr(($t492 >> 8) & 255); $__astroCompiler_M[$t491 + 2] = chr(($t492 >> 16) & 255); $__astroCompiler_M[$t491 + 3] = chr(($t492 >> 24) & 255);
$t493 = $l0 + 8; $t494 = $l8; if ($t493 < 0 || $t493 + 4 > $__astroCompiler_N) __oob($t493);
$__astroCompiler_M[$t493] = chr($t494 & 255); $__astroCompiler_M[$t493 + 1] = chr(($t494 >> 8) & 255); $__astroCompiler_M[$t493 + 2] = chr(($t494 >> 16) & 255); $__astroCompiler_M[$t493 + 3] = chr(($t494 >> 24) & 255);
$t495 = $l0 + 4; $t496 = $l7; if ($t495 < 0 || $t495 + 4 > $__astroCompiler_N) __oob($t495);
$__astroCompiler_M[$t495] = chr($t496 & 255); $__astroCompiler_M[$t495 + 1] = chr(($t496 >> 8) & 255); $__astroCompiler_M[$t495 + 2] = chr(($t496 >> 16) & 255); $__astroCompiler_M[$t495 + 3] = chr(($t496 >> 24) & 255);
$t497 = $l0; $t498 = $l6; if ($t497 < 0 || $t497 + 4 > $__astroCompiler_N) __oob($t497);
$__astroCompiler_M[$t497] = chr($t498 & 255); $__astroCompiler_M[$t497 + 1] = chr(($t498 >> 8) & 255); $__astroCompiler_M[$t497 + 2] = chr(($t498 >> 16) & 255); $__astroCompiler_M[$t497 + 3] = chr(($t498 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
