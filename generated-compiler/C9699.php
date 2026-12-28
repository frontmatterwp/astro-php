<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9699 {
public static function f9699($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 464) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l6 | $l2;
$t4 = $l5 + 20; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 21; $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 16; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l4 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C9901::f9901(($l5 + 328) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1], ($l5 + 16) & 0xFFFFFFFF);
$l8 = 65534;
do {
do {
$t15 = $l5 + 328; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$l4 = (ord($__astroCompiler_M[$t15]) | (ord($__astroCompiler_M[$t15 + 1]) << 8));
$t16 = ($l4 !== 65534);
if ($t16) { break 1; }
$t17 = $l5 + 340; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l14 = unpack('P', $__astroCompiler_M, $t17)[1];
$t18 = $l5 + 304; $t19 = $l14; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l5 + 348; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l15 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 312; $t22 = $l15; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l5 + 120; $t24 = $l14; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l5 + 128; $t26 = $l15; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l5 + 356; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 136; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 336; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 332; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l10 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 360; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l5 + 364; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
break 2;
} while (false);
$t34 = $l5 + 340; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 304; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l5 + 348; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l5 + 312; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l5 + 356; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l5 + 320; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 360; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l6 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l5 + 364; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l5 + 330; if ($t45 < 0 || $t45 + 2 > $__astroCompiler_N) __oob($t45);
$l11 = (ord($__astroCompiler_M[$t45]) | (ord($__astroCompiler_M[$t45 + 1]) << 8));
$t46 = $l5 + 332; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l8 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 336; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l12 = unpack('V', $__astroCompiler_M, $t47)[1];
$l13 = ((($l5 + 168) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l13, ((($l5 + 328) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 96);
$t48 = $l5 + 176; $t49 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 172; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5 + 170; $t53 = $l11; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255);
$t54 = $l5 + 204; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l5 + 200; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l5 + 168; $t59 = $l4; if ($t58 < 0 || $t58 + 2 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255);
$t60 = $l5 + 304; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l5 + 180; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l5 + 312; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l5 + 188; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l5 + 320; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l5 + 196; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
C9721::f9721(($l5 + 328) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$l10 = 4294967295;
do {
$t69 = $l5 + 328; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l9 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l9 === 4294967295);
if ($t70) { break 1; }
$t71 = $l5 + 348; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l5 + 136; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 340; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l5 + 128; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l5 + 332; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l5 + 120; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l5 + 352; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l6 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l5 + 356; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l7 = unpack('V', $__astroCompiler_M, $t81)[1];
C9496::f9496(($l5 + 168) & 0xFFFFFFFF);
$l8 = 65534;
break 2;
} while (false);
$l9 = ($l5 + 180) & 0xFFFFFFFF;
$t82 = $l9; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l5 + 120; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l9 + 8; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l5 + 128; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l9 + 16; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l5 + 136; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
__copy($__astroCompiler_M, ($l5 + 24) & 0xFFFFFFFF, $l13, 96);
$l9 = $l12;
$l10 = $l8;
$l8 = $l4;
} while (false);
do {
do {
do {
$t91 = ($l3 === 0);
if ($t91) { break 1; }
$t92 = ($l8 === 65534);
if ($t92) { break 2; }
} while (false);
do {
$t93 = $l5 + 21; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$l4 = ord($__astroCompiler_M[$t93]);
$t94 = ($l4 === 255);
if ($t94) { break 1; }
$t95 = $l5 + 16; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
C11463::f11463($l4, unpack('V', $__astroCompiler_M, $t95)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733(($l5 + 8) & 0xFFFFFFFF, $l1);
$t96 = $l5 + 9; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$t97 = $l5 + 8; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$t98 = ((ord($__astroCompiler_M[$t97])) ? (ord($__astroCompiler_M[$t96])) : 0) + 1214912; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$t99 = $l2 & (ord($__astroCompiler_M[$t98]));
if ($t99) { break 2; }
C11464::f11464(($l5 + 144) & 0xFFFFFFFF, $l1);
$t100 = $l5 + 144; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = ((unpack('V', $__astroCompiler_M, $t100)[1]) === 4294967295);
if ($t101) { break 2; }
do {
$t102 = C9900::f9900(($l5 + 144) & 0xFFFFFFFF);
$l4 = $t102;
$t103 = (($l4 & 255) === 255);
if ($t103) { break 1; }
C11463::f11463($l4, $l1);
} while (false);
C9006::f9006(($l5 + 144) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t104 = $l0 + 8; $t105 = $l9; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = $l10; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0 + 2; $t109 = $l11; if ($t108 < 0 || $t108 + 2 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255);
$t110 = $l0; $t111 = $l8; if ($t110 < 0 || $t110 + 2 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255);
$t112 = $l5 + 120; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 12; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l5 + 128; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 20; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l5 + 136; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 28; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 36; $t122 = $l7; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l0 + 32; $t124 = $l6; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 96);
break 2;
} while (false);
$t125 = $l0 + 8; $t126 = $l9; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0 + 4; $t128 = $l10; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0 + 2; $t130 = $l11; if ($t129 < 0 || $t129 + 2 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255);
$t131 = $l0; $t132 = 65534; if ($t131 < 0 || $t131 + 2 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255);
$t133 = $l5 + 120; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 12; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l5 + 128; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 20; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l5 + 136; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 28; $t141 = unpack('V', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 36; $t143 = $l7; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l0 + 32; $t145 = $l6; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 96);
} while (false);
$__astroCompiler_G0 = ($l5 + 464) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
