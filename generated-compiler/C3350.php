<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3350 {
public static function f3350($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 27);
if ($t0) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l8 = ($l2 + 4294967270) & 0xFFFFFFFF;
$l9 = (($l8 > $l2)) ? 0 : $l8;
$l10 = ($l0 + 3) & 0xFFFFFFFF;
$l6 = 0;
$l8 = 0;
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
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ((($l6 + 26) & 0xFFFFFFFF) > $l2);
if ($t1) { break 33; }
$l7 = ($l8 + 32) & 0xFFFFFFFF;
C2411::f2411(($l5 + 40) & 0xFFFFFFFF, $l8, $l7, $l3, $l4, 1112164);
$t2 = $l5 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l11 = unpack('V', $__astroCompiler_M, $t3)[1];
$l12 = ($l1 + $l6) & 0xFFFFFFFF;
C799::f799(($l5 + 32) & 0xFFFFFFFF, 0, $l12, 26, 1112180);
$t4 = $l5 + 32; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C3347::f3347(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$l14 = $t6;
do {
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$t8 = (($l10 + (((__shru64($l14, 58)) & 0xFFFFFFFF))) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l11; $t10 = ord($__astroCompiler_M[$t8]); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = ($l8 === 1);
if ($t11) { break 3; }
$t12 = (($l10 + ((((__shru64($l14, 52)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l11 + 1; $t14 = ord($__astroCompiler_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = ($l8 <= 2);
if ($t15) { break 4; }
$t16 = (($l10 + ((((__shru64($l14, 46)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l11 + 2; $t18 = ord($__astroCompiler_M[$t16]); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = ($l8 === 3);
if ($t19) { break 5; }
$t20 = (($l10 + ((((__shru64($l14, 40)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l11 + 3; $t22 = ord($__astroCompiler_M[$t20]); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = ($l8 <= 4);
if ($t23) { break 6; }
$t24 = (($l10 + ((((__shru64($l14, 34)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = $l11 + 4; $t26 = ord($__astroCompiler_M[$t24]); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = ($l8 === 5);
if ($t27) { break 7; }
$t28 = (($l10 + ((((__shru64($l14, 28)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l11 + 5; $t30 = ord($__astroCompiler_M[$t28]); if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = ($l8 <= 6);
if ($t31) { break 8; }
$l13 = ($l14 & 0xFFFFFFFF);
$t32 = (($l10 + (($l13 >> (22 & 31)) & 63)) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l11 + 6; $t34 = ord($__astroCompiler_M[$t32]); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = ($l8 === 7);
if ($t35) { break 9; }
$t36 = (($l10 + (($l13 >> (16 & 31)) & 63)) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = $l11 + 7; $t38 = ord($__astroCompiler_M[$t36]); if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
C799::f799(($l5 + 24) & 0xFFFFFFFF, 6, $l12, 26, 1112324);
$t39 = $l5 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 28; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C3347::f3347(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
$l14 = $t41;
$t42 = ($l8 <= 8);
if ($t42) { break 10; }
$t43 = (($l10 + (((__shru64($l14, 58)) & 0xFFFFFFFF))) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = $l11 + 8; $t45 = ord($__astroCompiler_M[$t43]); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = ($l8 === 9);
if ($t46) { break 11; }
$t47 = (($l10 + ((((__shru64($l14, 52)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = $l11 + 9; $t49 = ord($__astroCompiler_M[$t47]); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = ($l8 <= 10);
if ($t50) { break 12; }
$t51 = (($l10 + ((((__shru64($l14, 46)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = $l11 + 10; $t53 = ord($__astroCompiler_M[$t51]); if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = ($l8 === 11);
if ($t54) { break 13; }
$t55 = (($l10 + ((((__shru64($l14, 40)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = $l11 + 11; $t57 = ord($__astroCompiler_M[$t55]); if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = ($l8 <= 12);
if ($t58) { break 14; }
$t59 = (($l10 + ((((__shru64($l14, 34)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = $l11 + 12; $t61 = ord($__astroCompiler_M[$t59]); if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = ($l8 === 13);
if ($t62) { break 15; }
$t63 = (($l10 + ((((__shru64($l14, 28)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = $l11 + 13; $t65 = ord($__astroCompiler_M[$t63]); if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = ($l8 <= 14);
if ($t66) { break 16; }
$l13 = ($l14 & 0xFFFFFFFF);
$t67 = (($l10 + (($l13 >> (22 & 31)) & 63)) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = $l11 + 14; $t69 = ord($__astroCompiler_M[$t67]); if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$t70 = ($l8 === 15);
if ($t70) { break 17; }
$t71 = (($l10 + (($l13 >> (16 & 31)) & 63)) & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = $l11 + 15; $t73 = ord($__astroCompiler_M[$t71]); if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
C799::f799(($l5 + 16) & 0xFFFFFFFF, 12, $l12, 26, 1112468);
$t74 = $l5 + 16; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l5 + 20; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = C3347::f3347(unpack('V', $__astroCompiler_M, $t74)[1], unpack('V', $__astroCompiler_M, $t75)[1]);
$l14 = $t76;
$t77 = ($l8 <= 16);
if ($t77) { break 18; }
$t78 = (($l10 + (((__shru64($l14, 58)) & 0xFFFFFFFF))) & 0xFFFFFFFF); if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$t79 = $l11 + 16; $t80 = ord($__astroCompiler_M[$t78]); if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = ($l8 === 17);
if ($t81) { break 19; }
$t82 = (($l10 + ((((__shru64($l14, 52)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$t83 = $l11 + 17; $t84 = ord($__astroCompiler_M[$t82]); if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255);
$t85 = ($l8 <= 18);
if ($t85) { break 20; }
$t86 = (($l10 + ((((__shru64($l14, 46)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$t87 = $l11 + 18; $t88 = ord($__astroCompiler_M[$t86]); if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = ($l8 === 19);
if ($t89) { break 21; }
$t90 = (($l10 + ((((__shru64($l14, 40)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$t91 = $l11 + 19; $t92 = ord($__astroCompiler_M[$t90]); if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = ($l8 <= 20);
if ($t93) { break 22; }
$t94 = (($l10 + ((((__shru64($l14, 34)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$t95 = $l11 + 20; $t96 = ord($__astroCompiler_M[$t94]); if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = ($l8 === 21);
if ($t97) { break 23; }
$t98 = (($l10 + ((((__shru64($l14, 28)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$t99 = $l11 + 21; $t100 = ord($__astroCompiler_M[$t98]); if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$t101 = ($l8 <= 22);
if ($t101) { break 24; }
$l13 = ($l14 & 0xFFFFFFFF);
$t102 = (($l10 + (($l13 >> (22 & 31)) & 63)) & 0xFFFFFFFF); if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$t103 = $l11 + 22; $t104 = ord($__astroCompiler_M[$t102]); if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = ($l8 === 23);
if ($t105) { break 25; }
$t106 = (($l10 + (($l13 >> (16 & 31)) & 63)) & 0xFFFFFFFF); if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = $l11 + 23; $t108 = ord($__astroCompiler_M[$t106]); if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
C799::f799(($l5 + 8) & 0xFFFFFFFF, 18, $l12, 26, 1112612);
$t109 = $l5 + 8; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l5 + 12; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = C3347::f3347(unpack('V', $__astroCompiler_M, $t109)[1], unpack('V', $__astroCompiler_M, $t110)[1]);
$l14 = $t111;
$t112 = ($l8 <= 24);
if ($t112) { break 26; }
$t113 = (($l10 + (((__shru64($l14, 58)) & 0xFFFFFFFF))) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$t114 = $l11 + 24; $t115 = ord($__astroCompiler_M[$t113]); if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
$t116 = ($l8 === 25);
if ($t116) { break 27; }
$t117 = (($l10 + ((((__shru64($l14, 52)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$t118 = $l11 + 25; $t119 = ord($__astroCompiler_M[$t117]); if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255);
$t120 = ($l8 <= 26);
if ($t120) { break 28; }
$t121 = (($l10 + ((((__shru64($l14, 46)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$t122 = $l11 + 26; $t123 = ord($__astroCompiler_M[$t121]); if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
$t124 = ($l8 === 27);
if ($t124) { break 29; }
$t125 = (($l10 + ((((__shru64($l14, 40)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$t126 = $l11 + 27; $t127 = ord($__astroCompiler_M[$t125]); if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
$t128 = ($l8 <= 28);
if ($t128) { break 30; }
$t129 = (($l10 + ((((__shru64($l14, 34)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$t130 = $l11 + 28; $t131 = ord($__astroCompiler_M[$t129]); if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
$t132 = ($l8 === 29);
if ($t132) { break 31; }
$t133 = (($l10 + ((((__shru64($l14, 28)) & 0xFFFFFFFF)) & 63)) & 0xFFFFFFFF); if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$t134 = $l11 + 29; $t135 = ord($__astroCompiler_M[$t133]); if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
$t136 = ($l8 <= 30);
if ($t136) { break 32; }
$l12 = ($l14 & 0xFFFFFFFF);
$t137 = (($l10 + (($l12 >> (22 & 31)) & 63)) & 0xFFFFFFFF); if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$t138 = $l11 + 30; $t139 = ord($__astroCompiler_M[$t137]); if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
$t140 = ($l8 === 31);
if ($t140) { break 33; }
$t141 = (($l10 + (($l12 >> (16 & 31)) & 63)) & 0xFFFFFFFF); if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$t142 = $l11 + 31; $t143 = ord($__astroCompiler_M[$t141]); if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255);
$l8 = $l7;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$t144 = ($l6 > $l9);
if ($t144) { break 35; }
continue 2;
} while (false);
break;
}
C11779::f11779(0, 0, 1112196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(1, 1, 1112212);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(2, 2, 1112228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(3, 3, 1112244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(4, 4, 1112260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(5, 5, 1112276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(6, 6, 1112292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(7, 7, 1112308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(8, 8, 1112340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(9, 9, 1112356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(10, 10, 1112372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(11, 11, 1112388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(12, 12, 1112404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(13, 13, 1112420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(14, 14, 1112436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(15, 15, 1112452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(16, 16, 1112484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(17, 17, 1112500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(18, 18, 1112516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(19, 19, 1112532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(20, 20, 1112548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(21, 21, 1112564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(22, 22, 1112580);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(23, 23, 1112596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(24, 24, 1112628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(25, 25, 1112644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(26, 26, 1112660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(27, 27, 1112676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(28, 28, 1112692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(29, 29, 1112708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(30, 30, 1112724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(31, 31, 1112740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l6, ($l6 + 26) & 0xFFFFFFFF, $l2, 1112148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l0 + 3) & 0xFFFFFFFF;
$l0 = __remu($l2, 3);
$l9 = ($l2 - $l0) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t145 = ($l6 < $l9);
if ($t145) { break 1; }
$t146 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ($t146 === 0) { break 3; } elseif ($t146 === 1) { break 2; } else { break 14; }
} while (false);
$l12 = ($l6 + 3) & 0xFFFFFFFF;
$t147 = ($l12 <= $l2);
if ($t147) { break 3; }
C11770::f11770($l6, ($l6 + 3) & 0xFFFFFFFF, $l2, 1112052);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t148 = ($l7 >= $l4);
if ($t148) { break 4; }
$l11 = ($l3 + $l7) & 0xFFFFFFFF;
$l10 = ($l1 + $l9) & 0xFFFFFFFF;
$t149 = $l10; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$l6 = ord($__astroCompiler_M[$t149]);
$t150 = (($l8 + (($l6 & 252) >> (2 & 31))) & 0xFFFFFFFF); if ($t150 < 0 || $t150 + 1 > $__astroCompiler_N) __oob($t150);
$t151 = $l11; $t152 = ord($__astroCompiler_M[$t150]); if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
$l12 = ($l7 + 1) & 0xFFFFFFFF;
$t153 = ($l12 >= $l4);
if ($t153) { break 5; }
$t154 = $l10 + 1; if ($t154 < 0 || $t154 + 1 > $__astroCompiler_N) __oob($t154);
$l10 = ord($__astroCompiler_M[$t154]);
$t155 = (($l8 + (((($l6 << (4 & 31)) & 0xFFFFFFFF) | (($l10 >> (4 & 31)) & 15)) & 63)) & 0xFFFFFFFF); if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$t156 = (($l11 + 1) & 0xFFFFFFFF); $t157 = ord($__astroCompiler_M[$t155]); if ($t156 < 0 || $t156 + 1 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255);
$l11 = ($l7 + 2) & 0xFFFFFFFF;
$t158 = ($l11 >= $l4);
if ($t158) { break 6; }
$l6 = (($l10 << (2 & 31)) & 0xFFFFFFFF) & 60;
$l10 = 3;
break 11;
} while (false);
$t159 = ($l7 >= $l4);
if ($t159) { break 6; }
$l10 = 2;
$t160 = (($l1 + $l9) & 0xFFFFFFFF); if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$l6 = ord($__astroCompiler_M[$t160]);
$t161 = (($l8 + (($l6 & 252) >> (2 & 31))) & 0xFFFFFFFF); if ($t161 < 0 || $t161 + 1 > $__astroCompiler_N) __oob($t161);
$t162 = (($l3 + $l7) & 0xFFFFFFFF); $t163 = ord($__astroCompiler_M[$t161]); if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255);
do {
$l11 = ($l7 + 1) & 0xFFFFFFFF;
$t164 = ($l11 >= $l4);
if ($t164) { break 1; }
$l6 = (($l6 << (4 & 31)) & 0xFFFFFFFF) & 48;
break 11;
} while (false);
C11779::f11779($l11, $l4, 1112036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l7 + 4) & 0xFFFFFFFF;
C2411::f2411($l5, $l7, $l13, $l3, $l4, 1112068);
$t165 = $l5 + 4; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l11 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = ($l11 === 0);
if ($t166) { break 6; }
$t167 = $l5; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l10 = unpack('V', $__astroCompiler_M, $t167)[1];
$l6 = ($l1 + $l6) & 0xFFFFFFFF;
$t168 = $l6; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$l7 = ord($__astroCompiler_M[$t168]);
$t169 = (($l8 + (($l7 & 252) >> (2 & 31))) & 0xFFFFFFFF); if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$t170 = $l10; $t171 = ord($__astroCompiler_M[$t169]); if ($t170 < 0 || $t170 + 1 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255);
$t172 = ($l11 === 1);
if ($t172) { break 7; }
$t173 = (($l6 + 1) & 0xFFFFFFFF); if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$t174 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = ord($__astroCompiler_M[$t173]);
$t175 = (($l8 + (($t174 | (($l7 >> (4 & 31)) & 15)) & 63)) & 0xFFFFFFFF); if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$t176 = $l10 + 1; $t177 = ord($__astroCompiler_M[$t175]); if ($t176 < 0 || $t176 + 1 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255);
$t178 = ($l11 < 3);
if ($t178) { break 8; }
$t179 = (($l6 + 2) & 0xFFFFFFFF); if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$l6 = ord($__astroCompiler_M[$t179]);
$t180 = (($l8 + (((($l7 << (2 & 31)) & 0xFFFFFFFF) | (($l6 >> (6 & 31)) & 3)) & 63)) & 0xFFFFFFFF); if ($t180 < 0 || $t180 + 1 > $__astroCompiler_N) __oob($t180);
$t181 = $l10 + 2; $t182 = ord($__astroCompiler_M[$t180]); if ($t181 < 0 || $t181 + 1 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255);
do {
$t183 = ($l11 === 3);
if ($t183) { break 1; }
$t184 = (($l8 + ($l6 & 63)) & 0xFFFFFFFF); if ($t184 < 0 || $t184 + 1 > $__astroCompiler_N) __oob($t184);
$t185 = $l10 + 3; $t186 = ord($__astroCompiler_M[$t184]); if ($t185 < 0 || $t185 + 1 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255);
$l6 = $l12;
$l7 = $l13;
continue 2;
} while (false);
break;
}
C11779::f11779(3, 3, 1112132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l7, $l4, 1111972);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l12, $l4, 1111988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l11, $l4, 1112004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l7, $l4, 1112020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(0, 0, 1112084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(1, 1, 1112100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(2, 2, 1112116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t187 = (($l8 + $l6) & 0xFFFFFFFF); if ($t187 < 0 || $t187 + 1 > $__astroCompiler_N) __oob($t187);
$t188 = (($l3 + $l11) & 0xFFFFFFFF); $t189 = ord($__astroCompiler_M[$t187]); if ($t188 < 0 || $t188 + 1 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255);
$l7 = ($l10 + $l7) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
