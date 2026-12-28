<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C435 {
public static function f435($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C630::f630(($l2 + 156) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
C3367::f3367(($l2 + 144) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t1 = $l2 + 144; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 148; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C838::f838(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l4 = $t3;
C3367::f3367(($l2 + 136) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t4 = $l2 + 136; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 140; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C839::f839(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$l5 = $t6;
C3367::f3367(($l2 + 128) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t7 = $l2 + 128; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 132; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C87::f87(($l2 + 176) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], 46);
C781::f781(($l2 + 120) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$t9 = $l2 + 124; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 120; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
C3367::f3367(($l2 + 112) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t11 = $l2 + 112; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 116; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C636::f636(($l2 + 220) & 0xFFFFFFFF, ($l7) ? $l7 : (unpack('V', $__astroCompiler_M, $t11)[1]), ($l7) ? $l6 : (unpack('V', $__astroCompiler_M, $t12)[1]));
C5931::f5931(($l2 + 104) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$l8 = $l4 | $l5;
$l9 = ($l0 + 24) & 0xFFFFFFFF;
$t13 = $l2 + 104; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 108; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = ($l4 + (((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l4;
$t15 = ($l7 === $l6);
if ($t15) { break 3; }
$l4 = ($l7 + 8) & 0xFFFFFFFF;
$t16 = $l7; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17) { continue 1; }
$t18 = $l7 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C844::f844(($l2 + 232) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t18)[1]) + 8) & 0xFFFFFFFF);
C3367::f3367(($l2 + 96) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
do {
$t19 = $l2 + 96; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 100; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C3358::f3358(unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1], 1083602, 11);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = $l0 + 97; $t24 = 1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
} while (false);
do {
$t25 = C631::f631(($l2 + 232) & 0xFFFFFFFF, 1083616);
$t26 = (($l8 & $t25) === 0);
if ($t26) { break 1; }
$t27 = $l0 + 32; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = ((unpack('V', $__astroCompiler_M, $t27)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t28 = $l0 + 28; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = ((unpack('V', $__astroCompiler_M, $t28)[1]) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t29 = ($l7 === 0);
if ($t29) { break 2; }
$l7 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t30 = C992::f992($l3, ($l2 + 156) & 0xFFFFFFFF);
$t31 = $t30;
if ($t31) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C912::f912(($l2 + 176) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t32 = $l2 + 188; $t33 = $l5; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
C927::f927($l9, ($l2 + 176) & 0xFFFFFFFF);
} while (false);
C3367::f3367(($l2 + 88) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t34 = $l2 + 88; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 92; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C7066::f7066(($l2 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], 1083624, 7);
do {
do {
$t36 = $l2 + 80; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l7 === 0);
if ($t37) { break 1; }
$t38 = $l2 + 84; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l3 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l2 + 168; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 172; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = C662::f662(($l2 + 168) & 0xFFFFFFFF, 1083636);
$t44 = $t43;
if ($t44) { break 6; }
$t45 = $l0 + 44; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l0 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
C636::f636(($l2 + 176) & 0xFFFFFFFF, $l7, $l3);
$t47 = C1005::f1005(($l2 + 176) & 0xFFFFFFFF, $l6, $l4);
$t48 = $t47;
if ($t48) { break 2; }
C20::f20(($l2 + 176) & 0xFFFFFFFF);
C636::f636(($l2 + 176) & 0xFFFFFFFF, $l7, $l3);
C802::f802(($l0 + 36) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
break 4;
} while (false);
C140::f140(($l2 + 232) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C20::f20(($l2 + 176) & 0xFFFFFFFF);
} while (false);
$t49 = ($l8 === 0);
if ($t49) { break 3; }
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = ((unpack('V', $__astroCompiler_M, $t50)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t51 = $l0 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = ((unpack('V', $__astroCompiler_M, $t51)[1]) + 4294967280) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = ($l7 === 0);
if ($t52) { break 2; }
$l7 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t53 = C992::f992($l3, ($l2 + 156) & 0xFFFFFFFF);
$t54 = ($t53 === 0);
if ($t54) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C912::f912(($l2 + 176) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t55 = $l2 + 188; $t56 = $l5; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
C927::f927($l0, ($l2 + 176) & 0xFFFFFFFF);
} while (false);
C140::f140(($l2 + 232) & 0xFFFFFFFF);
} while (false);
$t57 = ($l8 === 0);
if ($t57) { break 3; }
$t58 = $l2 + 228; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l2 + 184; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 220; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 176; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = C835::f835(($l0 + 80) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
break 4;
} while (false);
C3367::f3367(($l2 + 72) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
do {
do {
$t65 = $l2 + 72; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l2 + 76; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = C90::f90(unpack('V', $__astroCompiler_M, $t65)[1], unpack('V', $__astroCompiler_M, $t66)[1], 46);
$t68 = $t67;
if ($t68) { break 1; }
C912::f912(($l2 + 176) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t69 = C835::f835(($l0 + 64) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
C3367::f3367(($l2 + 64) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t70 = $l2 + 64; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 68; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
C87::f87(($l2 + 176) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t70)[1], unpack('V', $__astroCompiler_M, $t71)[1], 46);
C781::f781(($l2 + 56) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$t72 = $l2 + 56; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l7 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l7 === 0);
if ($t73) { break 1; }
$t74 = $l2 + 60; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C636::f636(($l2 + 244) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t74)[1]);
$t75 = C835::f835(($l0 + 64) & 0xFFFFFFFF, ($l2 + 244) & 0xFFFFFFFF);
} while (false);
do {
$t76 = ($l8 === 0);
if ($t76) { break 1; }
$l4 = ($l0 + 12) & 0xFFFFFFFF;
$t77 = $l0 + 20; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l7 = ((unpack('V', $__astroCompiler_M, $t77)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t78 = $l0 + 16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = ((unpack('V', $__astroCompiler_M, $t78)[1]) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t79 = ($l7 === 0);
if ($t79) { break 2; }
$l7 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t80 = C992::f992($l3, ($l2 + 156) & 0xFFFFFFFF);
$t81 = ($t80 === 0);
if ($t81) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C912::f912(($l2 + 176) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t82 = $l2 + 188; $t83 = $l5; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
C927::f927($l4, ($l2 + 176) & 0xFFFFFFFF);
} while (false);
$t84 = $l0 + 44; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l7 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l0 + 40; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l3 = unpack('V', $__astroCompiler_M, $t85)[1];
C636::f636(($l2 + 176) & 0xFFFFFFFF, 1083631, 4);
do {
$t86 = C1005::f1005(($l2 + 176) & 0xFFFFFFFF, $l3, $l7);
$t87 = $t86;
if ($t87) { break 1; }
C20::f20(($l2 + 176) & 0xFFFFFFFF);
C636::f636(($l2 + 176) & 0xFFFFFFFF, 1083631, 4);
C802::f802(($l0 + 36) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
C20::f20(($l2 + 176) & 0xFFFFFFFF);
} while (false);
C140::f140(($l2 + 232) & 0xFFFFFFFF);
} while (false);
C20::f20(($l2 + 220) & 0xFFFFFFFF);
} while (false);
C140::f140(($l2 + 156) & 0xFFFFFFFF);
$t88 = $l1 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C630::f630(($l2 + 156) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t88)[1]) + 8) & 0xFFFFFFFF);
do {
$t89 = C631::f631(($l2 + 156) & 0xFFFFFFFF, 1087196);
$t90 = ($t89 === 0);
if ($t90) { break 1; }
C3367::f3367(($l2 + 48) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
$t91 = $l2 + 48; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l2 + 52; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = C838::f838(unpack('V', $__astroCompiler_M, $t91)[1], unpack('V', $__astroCompiler_M, $t92)[1]);
$t94 = $t93;
if ($t94) { break 1; }
$t95 = $l0 + 98; $t96 = 1; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
} while (false);
do {
do {
do {
do {
$t97 = C631::f631(($l2 + 156) & 0xFFFFFFFF, 1084724);
$t98 = $t97;
if ($t98) { break 1; }
C3367::f3367(($l2 + 40) & 0xFFFFFFFF, ($l2 + 156) & 0xFFFFFFFF);
do {
do {
$t99 = $l2 + 40; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l3 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l2 + 44; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l4 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = C716::f716($l3, $l4, 1081868, 3);
$t102 = $t101;
if ($t102) { break 1; }
$t103 = C716::f716($l3, $l4, 1084256, 8);
$t104 = ($t103 === 0);
if ($t104) { break 2; }
} while (false);
$t105 = $l0 + 100; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$l7 = ord($__astroCompiler_M[$t105]);
break 3;
} while (false);
$t106 = $l0 + 100; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l7 = ord($__astroCompiler_M[$t106]);
$t107 = C716::f716($l3, $l4, 1084264, 8);
$t108 = $t107;
if ($t108) { break 2; }
break 3;
} while (false);
$t109 = $l0 + 100; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$t110 = ord($__astroCompiler_M[$t109]);
if ($t110) { break 3; }
$t111 = C632::f632($l1);
$t112 = ($t111 === 0);
if ($t112) { break 3; }
$t113 = $l1 + 8; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t113)[1]) + 20) & 0xFFFFFFFF);
$t114 = $l2 + 32; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l7 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l2 + 36; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
C883::f883(($l2 + 220) & 0xFFFFFFFF, $l7, ($l7 + (((unpack('V', $__astroCompiler_M, $t115)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l8 = ($l1 + 12) & 0xFFFFFFFF;
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, $l8);
$t116 = $l2 + 28; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l7 = ((unpack('V', $__astroCompiler_M, $t116)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t117 = $l2 + 24; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l3 = ((unpack('V', $__astroCompiler_M, $t117)[1]) + 4294967292) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t118 = ($l7 === 0);
if ($t118) { break 2; }
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l3 + 4) & 0xFFFFFFFF;
$l6 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l6;
$t119 = $l4; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$t120 = ((ord($__astroCompiler_M[$t119])) !== 5);
if ($t120) { continue 1; }
break;
}
$t121 = $l6; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = $l2 + 224; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = $l2 + 228; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
C759::f759($l0, ((unpack('V', $__astroCompiler_M, $t121)[1]) + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t122)[1], unpack('V', $__astroCompiler_M, $t123)[1]);
break 2;
} while (false);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, $l8);
$t124 = $l2 + 20; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l3 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l2 + 16; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l7 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l2 + 224; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l2 + 228; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
C756::f756(($l2 + 232) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t126)[1], unpack('V', $__astroCompiler_M, $t127)[1]);
do {
$t128 = $l2 + 232; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = ((unpack('V', $__astroCompiler_M, $t128)[1]) === 4294967295);
if ($t129) { break 1; }
C754::f754($l0, ($l2 + 232) & 0xFFFFFFFF);
break 2;
} while (false);
C984::f984(($l2 + 176) & 0xFFFFFFFF, $l7, ($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t130 = $l2 + 180; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = $l2 + 184; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
C6866::f6866(($l2 + 244) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t130)[1], unpack('V', $__astroCompiler_M, $t131)[1], 1, 0);
C301::f301(($l2 + 176) & 0xFFFFFFFF);
$t132 = $l2 + 248; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$t133 = $l2 + 252; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
C7170::f7170(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t132)[1], unpack('V', $__astroCompiler_M, $t133)[1]);
$t134 = $l2 + 8; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = $l2 + 12; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
C636::f636(($l2 + 176) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t134)[1], unpack('V', $__astroCompiler_M, $t135)[1]);
$t136 = $l2 + 188; $t137 = 4294967295; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 200; $t139 = 0; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
C755::f755(($l0 + 48) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
C20::f20(($l2 + 244) & 0xFFFFFFFF);
} while (false);
C869::f869(($l2 + 220) & 0xFFFFFFFF);
break 3;
} while (false);
$t140 = $l0 + 100; $t141 = 1; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255);
} while (false);
$t142 = $l1 + 8; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
C1006::f1006($l0, unpack('V', $__astroCompiler_M, $t142)[1]);
C436::f436($l0, ($l1 + 12) & 0xFFFFFFFF);
$t143 = $l0 + 100; $t144 = $l7; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
} while (false);
C140::f140(($l2 + 156) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
