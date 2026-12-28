<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2870 {
public static function f2870($l0, $l1, $l2, $l3, $l4) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__astroCompiler_G0 - 448) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
$t0 = $l0 + 61; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (((ord($__astroCompiler_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
$t6 = C7057::f7057(1108744, 64);
$t7 = C6877::f6877($t6, $l7, $l6);
C2690::f2690($l4, $t7);
break 2;
} while (false);
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0 + 44; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l10 = ord($__astroCompiler_M[$t10]);
$t11 = $l0 + 36; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l5 + 232; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 28; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 224; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0 + 20; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l5 + 216; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0 + 12; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l5 + 208; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
do {
do {
do {
$l11 = ($l4 + 224) & 0xFFFFFFFF;
$t23 = C2561::f2561(($l5 + 208) & 0xFFFFFFFF);
$l12 = $t23;
$t24 = C2567::f2567($l11, $l12);
$l0 = $t24;
$t25 = $l0 & 16384;
if ($t25) { break 1; }
$t26 = (($l10 & 255) !== 2);
if ($t26) { break 2; }
break 4;
} while (false);
$t27 = (($l0 & 32768) === 0);
if ($t27) { break 3; }
C2857::f2857(($l5 + 200) & 0xFFFFFFFF, $l11, $l12);
$t28 = $l5 + 204; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l12 = ((unpack('V', $__astroCompiler_M, $t28)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t29 = $l5 + 200; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l13 = unpack('V', $__astroCompiler_M, $t29)[1];
$l14 = ($l13 + 4294967292) & 0xFFFFFFFF;
$t30 = $l5 + 212; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l15 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 208; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l16 = unpack('V', $__astroCompiler_M, $t31)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l13;
$t32 = ($l12 === 0);
if ($t32) { break 3; }
$l12 = ($l12 + 4294967280) & 0xFFFFFFFF;
$l14 = ($l14 + 16) & 0xFFFFFFFF;
$l13 = ($l0 + 16) & 0xFFFFFFFF;
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('V', $__astroCompiler_M, $t33)[1]) !== $l16);
if ($t34) { continue 1; }
$t35 = $l0 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) !== $l15);
if ($t36) { continue 1; }
break;
}
$t37 = (($l10 & 255) === 2);
if ($t37) { break 3; }
$t38 = $l14; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (unpack('V', $__astroCompiler_M, $t38)[1]) & 16384;
if ($t39) { break 3; }
} while (false);
C3422::f3422(($l5 + 240) & 0xFFFFFFFF, ($l5 + 208) & 0xFFFFFFFF);
do {
$t40 = ($l8 === 0);
if ($t40) { break 1; }
$t41 = $l5 + 240; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l5 + 244; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C1018::f1018(($l5 + 256) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t41)[1], unpack('V', $__astroCompiler_M, $t42)[1], $l8, 1);
do {
do {
$t43 = (($l10 & 1) === 0);
if ($t43) { break 1; }
$t44 = $l9 + 24; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l5 + 272; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l9 + 32; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l5 + 280; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l9 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l17 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l9 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l18 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l9 + 12; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l19 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l9 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l20 = unpack('V', $__astroCompiler_M, $t53)[1];
break 2;
} while (false);
$l19 = 0;
$t54 = $l4 + 352; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = C2855::f2855(unpack('V', $__astroCompiler_M, $t54)[1], 0, 0, 38, $l9);
$l0 = $t55;
$t56 = $l4 + 352; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l17 = unpack('V', $__astroCompiler_M, $t56)[1];
C1155::f1155(($l5 + 272) & 0xFFFFFFFF, $l17, 67, $l0);
$l20 = 4;
$l18 = 0;
} while (false);
$t57 = $l5 + 296; $t58 = 0; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 288; $t60 = 4; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l4 + 352; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l5 + 300; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 272; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l0 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l5 + 276; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l16 = ($l0 + (((unpack('V', $__astroCompiler_M, $t65)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t66 = $l5 + 308; $t67 = $l16; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l9 = ((($l5 + 400) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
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
do {
do {
do {
$t68 = ($l0 === $l16);
if ($t68) { break 1; }
$t69 = $l0; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l12 = ord($__astroCompiler_M[$t69]);
$t70 = $l0 + 4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l14 = unpack('V', $__astroCompiler_M, $t70)[1];
$l13 = ($l0 + 8) & 0xFFFFFFFF;
$l0 = $l13;
$t71 = ($l12 + 4294967258) & 0xFFFFFFFF;
if ($t71 === 0) { break 3; } elseif ($t71 === 1) { continue 13; } else { break 2; }
} while (false);
$t72 = $l5 + 304; $t73 = $l16; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C1330::f1330(($l5 + 304) & 0xFFFFFFFF);
$t74 = C2561::f2561(($l5 + 208) & 0xFFFFFFFF);
C2857::f2857(($l5 + 128) & 0xFFFFFFFF, $l11, $t74);
$t75 = $l5 + 132; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l0 = ((unpack('V', $__astroCompiler_M, $t75)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t76 = $l5 + 128; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l12 = unpack('V', $__astroCompiler_M, $t76)[1];
$l14 = ($l12 + 4294967284) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t77 = ($l0 === 0);
if ($t77) { break 2; }
$l0 = ($l0 + 4294967280) & 0xFFFFFFFF;
$l14 = ($l14 + 16) & 0xFFFFFFFF;
$t78 = $l12 + 12; if ($t78 < 0 || $t78 + 2 > $__astroCompiler_N) __oob($t78);
$l13 = (ord($__astroCompiler_M[$t78]) | (ord($__astroCompiler_M[$t78 + 1]) << 8));
$l12 = ($l12 + 16) & 0xFFFFFFFF;
$t79 = (($l13 & 40043) === 0);
if ($t79) { continue 1; }
break;
}
$t80 = $l14; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l5 + 208; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = ((unpack('V', $__astroCompiler_M, $t80)[1]) !== (unpack('V', $__astroCompiler_M, $t81)[1]));
if ($t82) { break 2; }
$t83 = (($l14 + 4) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l5 + 212; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = ((unpack('V', $__astroCompiler_M, $t83)[1]) !== (unpack('V', $__astroCompiler_M, $t84)[1]));
if ($t85) { break 2; }
} while (false);
C1074::f1074(($l5 + 120) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF, $l4);
$t86 = $l5 + 124; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l0 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l5 + 432; $t88 = 1; if ($t87 < 0 || $t87 + 2 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255);
$t89 = $l5 + 424; $t90 = -4294967296; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l5 + 420; $t92 = 255; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l5 + 416; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 412; $t96 = $l0; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l5 + 408; $t98 = 0; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
$t99 = $l5 + 404; $t100 = $l6; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l5 + 400; $t102 = $l7; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4 + 352; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l0 = unpack('V', $__astroCompiler_M, $t103)[1];
C1153::f1153(($l5 + 320) & 0xFFFFFFFF, $l0, ($l5 + 400) & 0xFFFFFFFF);
$t104 = C2509::f2509($l0, $l7, $l6, 1, ($l5 + 320) & 0xFFFFFFFF);
$l0 = $t104;
do {
$t105 = $l1;
if ($t105) { break 1; }
C2734::f2734($l2, 32, $l0);
break 2;
} while (false);
$t106 = $l4 + 352; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = C2855::f2855(unpack('V', $__astroCompiler_M, $t106)[1], $l7, $l6, 32, $l0);
C2734::f2734($l2, 67, $t107);
} while (false);
$t108 = $l5 + 296; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l5 + 352; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l5 + 288; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l5 + 344; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l5 + 360; $t115 = 4294967295; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l5 + 340; $t117 = $l17; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l5 + 336; $t119 = $l18; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l5 + 332; $t121 = $l19; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l5 + 328; $t123 = $l20; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l5 + 320; $t125 = 0; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
C1074::f1074(($l5 + 112) & 0xFFFFFFFF, ($l5 + 256) & 0xFFFFFFFF, $l4);
$t126 = $l4 + 352; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l0 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l5 + 116; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l12 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l5 + 440; $t129 = 280379760050175; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l5 + 432; $t131 = 0; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l5 + 428; $t133 = $l12; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$l12 = 0;
$t134 = $l5 + 424; $t135 = 0; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
$t136 = $l5 + 420; $t137 = $l0; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l5 + 416; $t139 = 0; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l5 + 408; $t141 = 4; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l5 + 400; $t143 = 0; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
C1152::f1152(($l5 + 372) & 0xFFFFFFFF, $l0, ($l5 + 400) & 0xFFFFFFFF);
$t144 = $l5 + 396; $t145 = 0; if ($t144 < 0 || $t144 + 1 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255);
$t146 = $l5 + 388; $t147 = -4294967296; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l5 + 364; $t149 = 0; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l5 + 408; $t151 = 0; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = C1116::f1116($l0, $l7, $l6, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 364) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF, $l8);
$l14 = $t152;
$t153 = C2647::f2647($l11, $l8);
$t154 = $t153; $t155 = 5; if ($t154 < 0 || $t154 + 2 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255);
$t156 = C2779::f2779($l0, $l7, $l6, 19, $l14);
$l14 = $t156;
C1075::f1075(($l5 + 104) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF, $l4);
$t157 = $l5 + 108; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l13 = unpack('V', $__astroCompiler_M, $t157)[1];
do {
do {
$t158 = ($l3 === 0);
if ($t158) { break 1; }
$t159 = $l4 + 352; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$l0 = unpack('V', $__astroCompiler_M, $t159)[1];
C1075::f1075(($l5 + 96) & 0xFFFFFFFF, $l3, $l4);
$t160 = $l5 + 100; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l12 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = $l5 + 400; $t162 = 0; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l5 + 240; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l5 + 408; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l5 + 248; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l5 + 416; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l5 + 420; $t170 = 4294967295; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
C2472::f2472(($l5 + 88) & 0xFFFFFFFF, $l0, 0, 0, 7, $l12, ($l5 + 400) & 0xFFFFFFFF, 0);
$t171 = $l5 + 92; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$l0 = unpack('V', $__astroCompiler_M, $t171)[1];
$l12 = 49;
break 2;
} while (false);
C1069::f1069(($l5 + 80) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF, $l4);
$t172 = $l5 + 84; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l0 = unpack('V', $__astroCompiler_M, $t172)[1];
} while (false);
$t173 = $l4 + 352; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l16 = unpack('V', $__astroCompiler_M, $t173)[1];
$t174 = $l5 + 412; $t175 = $l16; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l5 + 408; $t177 = 0; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255); $__astroCompiler_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroCompiler_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroCompiler_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l5 + 400; $t179 = 4; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
C2655::f2655(($l5 + 72) & 0xFFFFFFFF, $l16, 0, 0, ($l5 + 400) & 0xFFFFFFFF);
$t180 = $l4 + 352; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = $l5 + 76; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
C1394::f1394(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t180)[1], 0, 0, $l12, $l0, 23, unpack('V', $__astroCompiler_M, $t181)[1]);
$t182 = $l4 + 352; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l5 + 68; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = C2779::f2779(unpack('V', $__astroCompiler_M, $t182)[1], 0, 0, 12, unpack('V', $__astroCompiler_M, $t183)[1]);
$l0 = $t184;
do {
$t185 = ($l3 === 0);
if ($t185) { break 1; }
C1069::f1069(($l5 + 56) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF, $l4);
$t186 = $l5 + 60; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l12 = unpack('V', $__astroCompiler_M, $t186)[1];
$t187 = $l5 + 400; $t188 = 0; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l5 + 240; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l5 + 408; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l5 + 248; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l5 + 416; $t194 = unpack('V', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l5 + 420; $t196 = 4294967295; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l4 + 352; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l16 = unpack('V', $__astroCompiler_M, $t197)[1];
C1075::f1075(($l5 + 48) & 0xFFFFFFFF, $l3, $l4);
$t198 = $l5 + 52; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
C2472::f2472(($l5 + 40) & 0xFFFFFFFF, $l16, 0, 0, 7, unpack('V', $__astroCompiler_M, $t198)[1], ($l5 + 400) & 0xFFFFFFFF, 0);
$t199 = $l4 + 352; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$t200 = $l5 + 44; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
C2777::f2777(($l5 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t199)[1], 0, 0, 49, unpack('V', $__astroCompiler_M, $t200)[1], 0, 24, $l0);
$t201 = $l4 + 352; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$t202 = $l5 + 36; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
C1394::f1394(($l5 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t201)[1], 0, 0, 0, $l12, 21, unpack('V', $__astroCompiler_M, $t202)[1]);
$t203 = $l4 + 352; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$t204 = $l5 + 28; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = C2779::f2779(unpack('V', $__astroCompiler_M, $t203)[1], 0, 0, 12, unpack('V', $__astroCompiler_M, $t204)[1]);
$l0 = $t205;
} while (false);
$t206 = $l4 + 352; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
C2777::f2777(($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t206)[1], 0, 0, 7, $l13, 0, 24, $l0);
$t207 = $l4 + 352; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$t208 = $l5 + 20; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
C1154::f1154(($l5 + 400) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t207)[1], 21, unpack('V', $__astroCompiler_M, $t208)[1]);
$t209 = $l4 + 352; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
C1096::f1096(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t209)[1], $l7, $l6, 24, $l14, ($l5 + 400) & 0xFFFFFFFF);
$t210 = $l4 + 352; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l5 + 12; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
C1395::f1395($l5, unpack('V', $__astroCompiler_M, $t210)[1], $l7, $l6, 15, unpack('V', $__astroCompiler_M, $t211)[1]);
$t212 = $l5 + 4; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
C2734::f2734($l2, 6, unpack('V', $__astroCompiler_M, $t212)[1]);
break 15;
} while (false);
do {
$t213 = ($l12 === 67);
if ($t213) { break 1; }
C2734::f2734(($l5 + 288) & 0xFFFFFFFF, $l12, $l14);
break 11;
} while (false);
$t214 = $l14 + 12; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l15 = unpack('V', $__astroCompiler_M, $t214)[1];
$l0 = $l13;
$t215 = $l14 + 8; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$l12 = ord($__astroCompiler_M[$t215]);
$t216 = ($l12 === 31);
if ($t216) { continue 11; }
$t217 = $l5 + 316; $t218 = $l15; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l5 + 312; $t220 = $l12; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
$t221 = C6195::f6195(($l5 + 312) & 0xFFFFFFFF);
$t222 = $t221;
if ($t222) { break 10; }
$t223 = ($l12 + 4294967264) & 0xFFFFFFFF;
if ($t223 === 0) { break 2; } elseif ($t223 === 1) { break 7; } elseif ($t223 === 2) { break 3; } elseif ($t223 === 3) { break 10; } elseif ($t223 === 4) { break 10; } elseif ($t223 === 5) { break 4; } elseif ($t223 === 6) { break 5; } elseif ($t223 === 7) { break 10; } elseif ($t223 === 8) { break 6; } else { break 2; }
} while (false);
C2870::f2870($l14, 0, ($l5 + 288) & 0xFFFFFFFF, 0, $l4);
break 9;
} while (false);
$l14 = ($l15 + 8) & 0xFFFFFFFF;
C5931::f5931(($l5 + 192) & 0xFFFFFFFF, $l14);
$t224 = $l5 + 196; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$l0 = __mul32((unpack('V', $__astroCompiler_M, $t224)[1]), 36);
$t225 = $l5 + 192; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$l12 = unpack('V', $__astroCompiler_M, $t225)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t226 = ($l0 === 0);
if ($t226) { break 2; }
do {
$t227 = (($l12 + 32) & 0xFFFFFFFF); if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$t228 = C6175::f6175(ord($__astroCompiler_M[$t227]));
$t229 = $t228;
if ($t229) { break 1; }
$t230 = (($l12 + 4) & 0xFFFFFFFF); if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l10 = unpack('V', $__astroCompiler_M, $t230)[1];
$t231 = $l12; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l21 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = C7057::f7057(1108980, 166);
$t233 = C6877::f6877($t232, $l21, $l10);
C2690::f2690($l4, $t233);
} while (false);
$l12 = ($l12 + 36) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967260) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l5 + 184) & 0xFFFFFFFF, $l14);
$t234 = $l5 + 188; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l0 = __mul32((unpack('V', $__astroCompiler_M, $t234)[1]), 36);
$t235 = $l5 + 184; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l12 = unpack('V', $__astroCompiler_M, $t235)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t236 = ($l0 === 0);
if ($t236) { break 2; }
$l0 = ($l0 + 4294967260) & 0xFFFFFFFF;
$t237 = $l12 + 8; if ($t237 < 0 || $t237 + 1 > $__astroCompiler_N) __oob($t237);
$l14 = ord($__astroCompiler_M[$t237]);
$l12 = ($l12 + 36) & 0xFFFFFFFF;
$t238 = ($l14 === 0);
if ($t238) { continue 1; }
break;
}
$t239 = $l5 + 328; $t240 = 0; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l5 + 320; $t242 = 4; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
$t243 = $l4 + 352; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$t244 = $l5 + 332; $t245 = unpack('V', $__astroCompiler_M, $t243)[1]; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l5 + 408; $t247 = $l4; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$__astroCompiler_M[$t246] = chr($t247 & 255); $__astroCompiler_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroCompiler_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroCompiler_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l5 + 404; $t249 = ($l5 + 256) & 0xFFFFFFFF; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l5 + 400; $t251 = ($l5 + 320) & 0xFFFFFFFF; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255); $__astroCompiler_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroCompiler_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroCompiler_M[$t250 + 3] = chr(($t251 >> 24) & 255);
C2512::f2512($l15, ($l5 + 400) & 0xFFFFFFFF);
$t252 = $l4 + 352; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l0 = unpack('V', $__astroCompiler_M, $t252)[1];
$t253 = $l5 + 328; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
$t254 = $l5 + 408; $t255 = unpack('P', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
__st64($__astroCompiler_M, $t254, $t255);
$t256 = $l5 + 320; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
$t257 = $l5 + 400; $t258 = unpack('P', $__astroCompiler_M, $t256)[1]; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
__st64($__astroCompiler_M, $t257, $t258);
C2755::f2755(($l5 + 176) & 0xFFFFFFFF, $l0, 0, 0, ($l5 + 400) & 0xFFFFFFFF);
$t259 = $l5 + 180; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
C1395::f1395(($l5 + 168) & 0xFFFFFFFF, $l0, 0, 0, 25, unpack('V', $__astroCompiler_M, $t259)[1]);
$t260 = $l5 + 408; $t261 = 6; if ($t260 < 0 || $t260 + 1 > $__astroCompiler_N) __oob($t260);
$__astroCompiler_M[$t260] = chr($t261 & 255);
$t262 = $l5 + 404; $t263 = $l15; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroCompiler_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroCompiler_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$t264 = $l5 + 400; $t265 = 32; if ($t264 < 0 || $t264 + 1 > $__astroCompiler_N) __oob($t264);
$__astroCompiler_M[$t264] = chr($t265 & 255);
$t266 = $l5 + 172; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$t267 = $l5 + 412; $t268 = unpack('V', $__astroCompiler_M, $t266)[1]; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
C1141::f1141(($l5 + 364) & 0xFFFFFFFF, $l0, ($l5 + 400) & 0xFFFFFFFF);
break 2;
} while (false);
$t269 = $l15 + 12; if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$l12 = __mul32((unpack('V', $__astroCompiler_M, $t269)[1]), 36);
$t270 = $l15 + 8; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$l14 = unpack('V', $__astroCompiler_M, $t270)[1];
$l0 = ($l14 + 20) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t271 = ($l12 === 0);
if ($t271) { break 2; }
C6180::f6180(($l5 + 400) & 0xFFFFFFFF, ($l14 + 8) & 0xFFFFFFFF);
do {
$t272 = $l5 + 400; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$t273 = ((unpack('V', $__astroCompiler_M, $t272)[1]) === 0);
if ($t273) { break 1; }
$t274 = $l5 + 408; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$t275 = $l5 + 328; $t276 = unpack('V', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = $l5 + 400; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
$t278 = $l5 + 320; $t279 = unpack('P', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
__st64($__astroCompiler_M, $t278, $t279);
$t280 = $l0; if ($t280 < 0 || $t280 + 1 > $__astroCompiler_N) __oob($t280);
$t281 = ((ord($__astroCompiler_M[$t280])) === 255);
if ($t281) { break 1; }
$t282 = $l4 + 352; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$l10 = unpack('V', $__astroCompiler_M, $t282)[1];
C1075::f1075(($l5 + 160) & 0xFFFFFFFF, ($l5 + 256) & 0xFFFFFFFF, $l4);
$t283 = $l5 + 164; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$l21 = unpack('V', $__astroCompiler_M, $t283)[1];
$t284 = $l5 + 320; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
$t285 = $l9; $t286 = unpack('P', $__astroCompiler_M, $t284)[1]; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
__st64($__astroCompiler_M, $t285, $t286);
$t287 = $l5 + 328; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$t288 = $l9 + 8; $t289 = unpack('V', $__astroCompiler_M, $t287)[1]; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255); $__astroCompiler_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroCompiler_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroCompiler_M[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l5 + 400; $t291 = 0; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = $l5 + 420; $t293 = 4294967295; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$__astroCompiler_M[$t292] = chr($t293 & 255); $__astroCompiler_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroCompiler_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroCompiler_M[$t292 + 3] = chr(($t293 >> 24) & 255);
C2472::f2472(($l5 + 152) & 0xFFFFFFFF, $l10, 0, 0, 7, $l21, ($l5 + 400) & 0xFFFFFFFF, 0);
$t294 = $l5 + 156; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l21 = unpack('V', $__astroCompiler_M, $t294)[1];
$t295 = $l4 + 352; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
C2616::f2616(($l5 + 144) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t295)[1]);
$t296 = $l5 + 144; if ($t296 < 0 || $t296 + 1 > $__astroCompiler_N) __oob($t296);
$t297 = $l5 + 148; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
C1394::f1394(($l5 + 136) & 0xFFFFFFFF, $l10, 0, 0, 49, $l21, ord($__astroCompiler_M[$t296]), unpack('V', $__astroCompiler_M, $t297)[1]);
$t298 = $l5 + 140; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$t299 = (($l0 + 4) & 0xFFFFFFFF); $t300 = unpack('V', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l0; $t302 = 12; if ($t301 < 0 || $t301 + 1 > $__astroCompiler_N) __oob($t301);
$__astroCompiler_M[$t301] = chr($t302 & 255);
} while (false);
$l14 = ($l14 + 36) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967260) & 0xFFFFFFFF;
$l0 = ($l0 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t303 = $l4 + 352; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
C1155::f1155(($l5 + 364) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t303)[1], 32, $l15);
} while (false);
$t304 = $l5 + 364; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$l0 = unpack('V', $__astroCompiler_M, $t304)[1];
$t305 = $l5 + 368; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
C1439::f1439(($l5 + 288) & 0xFFFFFFFF, $l0, ($l0 + (((unpack('V', $__astroCompiler_M, $t305)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l0);
break 8;
} while (false);
$t306 = $l15 + 32; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$t307 = ((unpack('V', $__astroCompiler_M, $t306)[1]) === 0);
if ($t307) { break 5; }
C3422::f3422(($l5 + 400) & 0xFFFFFFFF, ($l15 + 24) & 0xFFFFFFFF);
C2734::f2734(($l5 + 288) & 0xFFFFFFFF, 34, $l15);
C2871::f2871(($l5 + 256) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF, $l4);
break 7;
} while (false);
C3422::f3422(($l5 + 400) & 0xFFFFFFFF, ($l15 + 8) & 0xFFFFFFFF);
C2734::f2734(($l5 + 288) & 0xFFFFFFFF, 37, $l15);
C2871::f2871(($l5 + 256) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF, $l4);
break 6;
} while (false);
C2870::f2870($l15, 0, ($l5 + 288) & 0xFFFFFFFF, ($l5 + 256) & 0xFFFFFFFF, $l4);
break 5;
} while (false);
C3422::f3422(($l5 + 400) & 0xFFFFFFFF, ($l15 + 8) & 0xFFFFFFFF);
C2734::f2734(($l5 + 288) & 0xFFFFFFFF, 40, $l15);
C2871::f2871(($l5 + 256) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF, $l4);
break 4;
} while (false);
$t308 = C6199::f6199($l15);
$t309 = $t308;
if ($t309) { break 3; }
$t310 = $l15 + 16; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$t311 = ((unpack('V', $__astroCompiler_M, $t310)[1]) === 0);
if ($t311) { break 2; }
C3422::f3422(($l5 + 400) & 0xFFFFFFFF, ($l15 + 8) & 0xFFFFFFFF);
C2734::f2734(($l5 + 288) & 0xFFFFFFFF, 33, $l15);
C2871::f2871(($l5 + 256) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF, $l4);
break 3;
} while (false);
C11809::f11809(1099056);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1099040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1099024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1099008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l5 + 448) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
