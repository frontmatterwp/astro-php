<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9914 {
public static function f9914($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 432) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l6 | $l2;
$t4 = $l5 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 13; $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l5 + 160; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 152; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C9915::f9915(($l5 + 304) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t17)[1]);
$l8 = 65535;
do {
do {
$t18 = $l5 + 304; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$l4 = (ord($__astroCompiler_M[$t18]) | (ord($__astroCompiler_M[$t18 + 1]) << 8));
$t19 = ($l4 !== 65535);
if ($t19) { break 1; }
$t20 = $l5 + 316; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l14 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 280; $t22 = $l14; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l5 + 324; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l15 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 288; $t25 = $l15; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l5 + 104; $t27 = $l14; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l5 + 112; $t29 = $l15; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l5 + 332; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l5 + 120; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 312; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 308; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l5 + 336; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l5 + 340; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
break 2;
} while (false);
$t37 = $l5 + 316; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l5 + 280; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l5 + 324; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l5 + 288; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l5 + 332; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l5 + 296; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 336; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 340; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l7 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 306; if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$l11 = (ord($__astroCompiler_M[$t48]) | (ord($__astroCompiler_M[$t48 + 1]) << 8));
$t49 = $l5 + 308; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l5 + 312; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l12 = unpack('V', $__astroCompiler_M, $t50)[1];
$l13 = ((($l5 + 152) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l13, ((($l5 + 304) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
$t51 = $l5 + 160; $t52 = $l12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l5 + 156; $t54 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l5 + 154; $t56 = $l11; if ($t55 < 0 || $t55 + 2 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255);
$t57 = $l5 + 188; $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 184; $t60 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l5 + 152; $t62 = $l4; if ($t61 < 0 || $t61 + 2 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l5 + 280; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l5 + 164; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l5 + 288; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l5 + 172; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l5 + 296; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l5 + 180; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C9721::f9721(($l5 + 304) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$l10 = 4294967295;
do {
$t72 = $l5 + 304; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l9 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l9 === 4294967295);
if ($t73) { break 1; }
$t74 = $l5 + 324; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l5 + 120; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l5 + 316; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l5 + 112; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l5 + 308; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l5 + 104; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l5 + 328; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l5 + 332; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l7 = unpack('V', $__astroCompiler_M, $t84)[1];
C8978::f8978(($l5 + 152) & 0xFFFFFFFF);
$l8 = 65535;
break 2;
} while (false);
$l9 = ($l5 + 164) & 0xFFFFFFFF;
$t85 = $l9; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l5 + 104; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l9 + 8; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l5 + 112; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l9 + 16; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l5 + 120; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
__copy($__astroCompiler_M, ($l5 + 16) & 0xFFFFFFFF, $l13, 88);
$l9 = $l12;
$l10 = $l8;
$l8 = $l4;
} while (false);
do {
do {
do {
$t94 = ($l3 === 0);
if ($t94) { break 1; }
$t95 = ($l8 === 65535);
if ($t95) { break 2; }
} while (false);
do {
$t96 = $l5 + 13; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$l4 = ord($__astroCompiler_M[$t96]);
$t97 = ($l4 === 255);
if ($t97) { break 1; }
$t98 = $l5 + 8; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
C11463::f11463($l4, unpack('V', $__astroCompiler_M, $t98)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l5, $l1);
$t99 = $l5 + 1; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$t100 = $l5; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$t101 = ((ord($__astroCompiler_M[$t100])) ? (ord($__astroCompiler_M[$t99])) : 0) + 1214912; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$t102 = $l2 & (ord($__astroCompiler_M[$t101]));
if ($t102) { break 2; }
C11464::f11464(($l5 + 128) & 0xFFFFFFFF, $l1);
$t103 = $l5 + 128; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = ((unpack('V', $__astroCompiler_M, $t103)[1]) === 4294967295);
if ($t104) { break 2; }
do {
$t105 = C9900::f9900(($l5 + 128) & 0xFFFFFFFF);
$l4 = $t105;
$t106 = (($l4 & 255) === 255);
if ($t106) { break 1; }
C11463::f11463($l4, $l1);
} while (false);
C9006::f9006(($l5 + 128) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t107 = $l0 + 8; $t108 = $l9; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0 + 4; $t110 = $l10; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 2; $t112 = $l11; if ($t111 < 0 || $t111 + 2 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255);
$t113 = $l0; $t114 = $l8; if ($t113 < 0 || $t113 + 2 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255);
$t115 = $l5 + 104; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 12; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l5 + 112; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 20; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l5 + 120; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 28; $t123 = unpack('V', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0 + 36; $t125 = $l7; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l0 + 32; $t127 = $l6; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 88);
break 2;
} while (false);
$t128 = $l0 + 8; $t129 = $l9; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l0 + 4; $t131 = $l10; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0 + 2; $t133 = $l11; if ($t132 < 0 || $t132 + 2 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255);
$t134 = $l0; $t135 = 65535; if ($t134 < 0 || $t134 + 2 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255);
$t136 = $l5 + 104; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 12; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l5 + 112; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 20; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l5 + 120; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0 + 36; $t146 = $l7; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 32; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 88);
} while (false);
$__astroCompiler_G0 = ($l5 + 432) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
