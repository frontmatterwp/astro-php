<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6084 {
public static function f6084($l0, $l1, $l2) {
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
$l11 = 0.0;
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = unpack('V', $__astroCompiler_M, $t2)[1];
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 2; }
} while (false);
do {
do {
do {
do {
$t6 = ((__popcnt($l2)) === 1);
if ($t6) { break 1; }
do {
do {
$t7 = ($l2 !== 10);
if ($t7) { break 1; }
$l2 = 0;
do {
$t8 = C6048::f6048($l1);
$l11 = ceil((__fdiv((__u64tof($t8)), (3.321928094887362))));
$t9 = ($l11 <= (-1.0));
if ($t9) { break 1; }
$t10 = ($l11 >= (4294967296.0));
if ($t10) { break 1; }
$l2 = __trunc_u32($l11);
} while (false);
C6034::f6034(($l3 + 8) & 0xFFFFFFFF, $l2);
C6015::f6015(($l3 + 20) & 0xFFFFFFFF, $l1);
do {
do {
$t11 = $l3 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l2 > 31);
if ($t14) { break 2; }
} while (false);
$t15 = $l3 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 40; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 32; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$l4 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 4294967295);
if ($t22) { break 1; }
$t23 = $l3 + 40; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l2 > 1);
if ($t24) { break 3; }
$t25 = ($l2 === 0);
if ($t25) { break 2; }
$t26 = $l3 + 36; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
break 11;
} while (false);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = unpack('V', $__astroCompiler_M, $t27)[1];
if ($t28) { break 10; }
} while (false);
C11779::f11779(0, 0, 1155780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l3 + 40; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 72; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 32; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 64; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
C6085::f6085(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, 10000);
$t35 = $l3 + 56; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 72; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l3 + 64; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 60; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l5 = unpack('V', $__astroCompiler_M, $t41)[1];
$l2 = 4;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = ($l2 === 0);
if ($t42) { break 2; }
$l1 = __divu($l5, 10);
C3077::f3077(($l3 + 8) & 0xFFFFFFFF, ($l5 - (__mul32($l1, 10))) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l3 + 72; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 40; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 64; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 32; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C6033::f6033(($l3 + 64) & 0xFFFFFFFF);
$t49 = $l3 + 56; $t50 = 17179879184; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 48; $t52 = 8589934591; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$l6 = (($l2 >> (1 & 31)) + 1) & 0xFFFFFFFF;
C6038::f6038(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t53 = $l3 + 72; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l1 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = ($l1 === 0);
if ($t54) { break 3; }
$t55 = $l3 + 68; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$l5 = ($l7 + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t56 = ($l2 === 0);
if ($t56) { break 3; }
do {
do {
$t57 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) === 4294967295);
if ($t58) { break 1; }
$t59 = (($l5 + 4294967288) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
break 2;
} while (false);
$t60 = (($l5 + 4294967284) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
} while (false);
do {
$t61 = ($l4 > $l6);
if ($t61) { break 1; }
C6009::f6009(($l3 + 48) & 0xFFFFFFFF, $l2, $l2);
$t62 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 60; $t64 = ((unpack('V', $__astroCompiler_M, $t62)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
C6038::f6038(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t65 = $l3 + 28; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l3 + 56; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 20; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l3 + 48; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
C6086::f6086(($l3 + 48) & 0xFFFFFFFF, 10000, 4, $l7, $l1, ($l1 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 10);
$t71 = $l3 + 16; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l2 = ((unpack('V', $__astroCompiler_M, $t71)[1]) + 4294967295) & 0xFFFFFFFF;
$t72 = $l3 + 12; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l1 = unpack('V', $__astroCompiler_M, $t72)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t73 = ($l2 === 4294967295);
if ($t73) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l5; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$t76 = ((ord($__astroCompiler_M[$t75])) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l3 + 16; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 8; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
C5980::f5980(($l3 + 64) & 0xFFFFFFFF);
break 10;
} while (false);
$t83 = $l3 + 16; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
do {
$t85 = C6048::f6048($l1);
$t86 = C11689::f11689((float)$l2);
$l11 = ceil((__fdiv((__u64tof($t85)), $t86)));
$t87 = (((int)(($l11 > (-1.0)))) === 0);
if ($t87) { break 1; }
$t88 = (((int)(($l11 < (4294967296.0)))) === 0);
if ($t88) { break 1; }
$l5 = __trunc_u32($l11);
} while (false);
C6034::f6034(($l3 + 8) & 0xFFFFFFFF, $l5);
C6015::f6015(($l3 + 20) & 0xFFFFFFFF, $l1);
do {
$t89 = ($l2 >= 257);
if ($t89) { break 1; }
$l5 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t90 = $l5 + 1158252; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l8 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = $l5 + 1158248; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l7 = unpack('V', $__astroCompiler_M, $t91)[1];
do {
$t92 = $l3 + 20; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = ((unpack('V', $__astroCompiler_M, $t92)[1]) === 4294967295);
if ($t93) { break 1; }
$t94 = $l3 + 28; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l5 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = ($l5 > 31);
if ($t95) { break 5; }
} while (false);
$t96 = $l3 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l3 + 40; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 20; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l3 + 32; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$l6 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t102 = $l3 + 32; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = ((unpack('V', $__astroCompiler_M, $t102)[1]) === 4294967295);
if ($t103) { break 1; }
$t104 = $l3 + 40; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l5 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = ($l5 > 1);
if ($t105) { break 3; }
$t106 = ($l5 === 0);
if ($t106) { break 2; }
$t107 = $l3 + 36; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l6 = unpack('V', $__astroCompiler_M, $t107)[1];
break 9;
} while (false);
$t108 = $l3 + 36; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = unpack('V', $__astroCompiler_M, $t108)[1];
if ($t109) { break 8; }
} while (false);
C11779::f11779(0, 0, 1155780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = $l3 + 40; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l3 + 72; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 32; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l3 + 64; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
C6085::f6085(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l7);
$t116 = $l3 + 56; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l3 + 72; $t118 = unpack('V', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 48; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l3 + 64; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l3 + 60; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l1 = unpack('V', $__astroCompiler_M, $t122)[1];
$l5 = $l8;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t123 = ($l5 === 0);
if ($t123) { break 2; }
do {
$t124 = ($l2 === 0);
if ($t124) { break 1; }
$l4 = __divu($l1, $l2);
C3077::f3077(($l3 + 8) & 0xFFFFFFFF, ($l1 - (__mul32($l4, $l2))) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l1 = $l4;
continue 2;
} while (false);
break;
}
C11820::f11820(1155812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t125 = $l3 + 72; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l3 + 40; $t127 = unpack('V', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 64; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l3 + 32; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l2, 257, 1155604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1155588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l2 = __clz32($l2);
$t131 = ($l2 === 31);
if ($t131) { break 1; }
do {
$l5 = $l2 ^ 31;
$t132 = __remu(32, $l5);
if ($t132) { break 1; }
C6040::f6040($l0, $l1, $l5);
break 7;
} while (false);
$t133 = C6048::f6048($l1);
$t134 = $l3 + 64; $t135 = $t133; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l3 + 48; $t137 = $l5; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = C6087::f6087(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$l12 = $t138;
C6034::f6034(($l3 + 48) & 0xFFFFFFFF, (__ltu64($l12, 4294967296)) ? (($l12 & 0xFFFFFFFF)) : 4294967295);
C6039::f6039($l3, $l1);
$l7 = ((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t139 = $l3; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l3 + 4; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l9 = ($l8 + (((unpack('V', $__astroCompiler_M, $t140)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t141 = ($l8 === $l9);
if ($t141) { break 1; }
$t142 = $l8; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l6 = unpack('V', $__astroCompiler_M, $t142)[1];
$l1 = (($l6 << (($l2 & 255) & 31)) & 0xFFFFFFFF) | $l1;
$l2 = ($l2 + 32) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l2 & 255;
$t143 = ($l4 < $l5);
if ($t143) { break 3; }
C3077::f3077(($l3 + 48) & 0xFFFFFFFF, $l1 & $l7);
$l1 = (($l4 > 32)) ? ($l6 >> ((($l5 - $l2) & 0xFFFFFFFF) & 31)) : ($l1 >> ($l5 & 31));
$l2 = ($l2 - $l5) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t144 = (($l2 & 255) === 0);
if ($t144) { break 1; }
C3077::f3077(($l3 + 48) & 0xFFFFFFFF, $l1);
} while (false);
$t145 = $l3 + 56; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l2 = ((unpack('V', $__astroCompiler_M, $t145)[1]) + 4294967295) & 0xFFFFFFFF;
$t146 = $l3 + 52; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l1 = unpack('V', $__astroCompiler_M, $t146)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t147 = ($l2 === 4294967295);
if ($t147) { break 2; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t148 = ($l5 === 0);
if ($t148) { break 2; }
$t149 = $l5; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$t150 = ord($__astroCompiler_M[$t149]);
if ($t150) { break 2; }
$t151 = $l3 + 56; $t152 = $l2; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t153 = $l3 + 56; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 8; $t155 = unpack('V', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 48; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
break 8;
} while (false);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11820::f11820(1155572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C6033::f6033(($l3 + 64) & 0xFFFFFFFF);
$t159 = $l3 + 60; $t160 = $l8; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 48; $t162 = 4294967295; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 56; $t164 = $l7; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 52; $t166 = (int)(($l7 !== 0)); if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$l9 = (($l5 >> (1 & 31)) + 1) & 0xFFFFFFFF;
C6038::f6038(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t167 = $l3 + 72; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l4 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = ($l4 === 0);
if ($t168) { break 2; }
$t169 = $l3 + 68; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l10 = unpack('V', $__astroCompiler_M, $t169)[1];
$l1 = ($l10 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t170 = ($l5 === 0);
if ($t170) { break 2; }
do {
do {
$t171 = $l5; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = ((unpack('V', $__astroCompiler_M, $t171)[1]) === 4294967295);
if ($t172) { break 1; }
$t173 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l6 = unpack('V', $__astroCompiler_M, $t173)[1];
break 2;
} while (false);
$t174 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$l6 = unpack('V', $__astroCompiler_M, $t174)[1];
} while (false);
do {
$t175 = ($l6 > $l9);
if ($t175) { break 1; }
C6009::f6009(($l3 + 48) & 0xFFFFFFFF, $l5, $l5);
$t176 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l3 + 60; $t178 = ((unpack('V', $__astroCompiler_M, $t176)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
C6038::f6038(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t179 = $l3 + 28; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$t180 = $l3 + 56; $t181 = unpack('V', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l3 + 20; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$t183 = $l3 + 48; $t184 = unpack('P', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
C6086::f6086(($l3 + 48) & 0xFFFFFFFF, $l7, $l8, $l10, $l4, ($l4 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2);
$t185 = $l3 + 16; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l2 = ((unpack('V', $__astroCompiler_M, $t185)[1]) + 4294967295) & 0xFFFFFFFF;
$t186 = $l3 + 12; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l1 = unpack('V', $__astroCompiler_M, $t186)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t187 = ($l2 === 4294967295);
if ($t187) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t188 = ($l5 === 0);
if ($t188) { break 1; }
$t189 = $l5; if ($t189 < 0 || $t189 + 1 > $__astroCompiler_N) __oob($t189);
$t190 = ((ord($__astroCompiler_M[$t189])) === 0);
if ($t190) { break 2; }
} while (false);
$t191 = $l3 + 16; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 8; $t193 = unpack('V', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 8; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
C5980::f5980(($l3 + 64) & 0xFFFFFFFF);
break 7;
} while (false);
$t197 = $l3 + 16; $t198 = $l2; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1155588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = $l6; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l5 = unpack('V', $__astroCompiler_M, $t199)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t200 = ($l5 === 0);
if ($t200) { break 2; }
do {
$t201 = ($l2 === 0);
if ($t201) { break 1; }
$l1 = __divu($l5, $l2);
C3077::f3077(($l3 + 8) & 0xFFFFFFFF, ($l5 - (__mul32($l1, $l2))) & 0xFFFFFFFF);
$l5 = $l1;
continue 2;
} while (false);
break;
}
C11820::f11820(1155796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5974::f5974(($l3 + 32) & 0xFFFFFFFF);
$t202 = $l3 + 16; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 8; $t204 = unpack('V', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l3 + 8; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
$t206 = $l0; $t207 = unpack('P', $__astroCompiler_M, $t205)[1]; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__st64($__astroCompiler_M, $t206, $t207);
break 3;
} while (false);
$t208 = $l4; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l2 = unpack('V', $__astroCompiler_M, $t208)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t209 = ($l2 === 0);
if ($t209) { break 2; }
$l5 = __divu($l2, 10);
C3077::f3077(($l3 + 8) & 0xFFFFFFFF, ($l2 - (__mul32($l5, 10))) & 0xFFFFFFFF);
$l2 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5974::f5974(($l3 + 32) & 0xFFFFFFFF);
$t210 = $l3 + 16; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 8; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 8; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
break 2;
} while (false);
$t216 = C6041::f6041(1, 1);
$l2 = $t216;
$t217 = $l0 + 8; $t218 = 1; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l0 + 4; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0; $t222 = 1; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2; $t224 = 0; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
