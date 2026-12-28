<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C843 {
public static function f843($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = ($l1 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = 0;
$l8 = $l1;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l14 = ($l8 + 4) & 0xFFFFFFFF;
$t0 = ($l14 === $l6);
if ($t0) { break 2; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t1 = $l14; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { continue 1; }
break;
}
$t3 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l14 = unpack('V', $__astroCompiler_M, $t3)[1];
C844::f844(($l5 + 52) & 0xFFFFFFFF, ($l14 + 8) & 0xFFFFFFFF);
$t4 = C631::f631(($l5 + 52) & 0xFFFFFFFF, 1087008);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = C631::f631(($l5 + 52) & 0xFFFFFFFF, 1087444);
$t7 = $t6;
if ($t7) { break 3; }
$t8 = C631::f631(($l5 + 52) & 0xFFFFFFFF, 1087072);
$t9 = ($t8 === 0);
if ($t9) { break 4; }
$l9 = $l8;
$l13 = $l8;
break 5;
} while (false);
$t10 = ($l12 === 0);
if ($t10) { break 7; }
do {
$t11 = $l12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = C859::f859($l8);
$t13 = $t12;
if ($t13) { break 1; }
C940::f940($l0, $l8, 1087246, 29);
break 8;
} while (false);
do {
$t14 = ($l13 === 0);
if ($t14) { break 1; }
$t15 = $l13; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C940::f940($l0, unpack('V', $__astroCompiler_M, $t15)[1], 1087246, 29);
break 8;
} while (false);
$t16 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l8 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
C856::f856(($l5 + 180) & 0xFFFFFFFF, $l0);
$t18 = $l5 + 120; $t19 = 37; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 116; $t21 = 1087275; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 184; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l5 + 108; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l5 + 104; $t26 = 3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 100; $t28 = 1086527; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l5 + 96; $t30 = 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l5 + 92; $t32 = 1083854; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 88; $t34 = 1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 84; $t36 = 1083705; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 80; $t38 = 23; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 76; $t40 = 1085212; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 72; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 68; $t44 = 1083705; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 64; $t46 = 14; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5 + 60; $t48 = 1085096; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 56; $t50 = 2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l5 + 52; $t52 = 1083852; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l14 = 0;
$l8 = 4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t53 = (((($l5 + 52) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l12 = unpack('V', $__astroCompiler_M, $t53)[1];
$l14 = ($l12 + $l14) & 0xFFFFFFFF;
$t54 = ($l14 < $l12);
if ($t54) { break 6; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t55 = ($l8 !== 76);
if ($t55) { continue 1; }
break;
}
C144::f144(($l0 + 144) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF, $l14);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
break 7;
} while (false);
$t56 = $l14 + 16; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ord($__astroCompiler_M[$t56]);
if ($t57) { break 3; }
$t58 = $l14 + 20; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l14 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l14 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l15 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l14 + 8; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l11 = unpack('V', $__astroCompiler_M, $t60)[1];
break 3;
} while (false);
$t61 = $l14 + 16; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) !== 1);
if ($t62) { break 2; }
$t63 = $l14 + 20; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l10 = unpack('V', $__astroCompiler_M, $t63)[1];
break 2;
} while (false);
do {
$t64 = C631::f631(($l5 + 52) & 0xFFFFFFFF, 1087100);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$l7 = $l8;
break 2;
} while (false);
$t66 = C631::f631(($l5 + 52) & 0xFFFFFFFF, 1087128);
$l12 = ($t66) ? $l8 : $l12;
} while (false);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
C140::f140(($l5 + 52) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11809::f11809(1083200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t67 = (($l9 | $l7) === 0);
if ($t67) { break 1; }
$l8 = 0;
$l14 = 0;
do {
$t68 = ($l13 === 0);
if ($t68) { break 1; }
$t69 = $l13; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = (unpack('V', $__astroCompiler_M, $t69)[1]); if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l5 + 184; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$l14 = 1;
} while (false);
$t73 = $l5 + 180; $t74 = $l14; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
do {
$t75 = ($l7 === 0);
if ($t75) { break 1; }
$t76 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = (unpack('V', $__astroCompiler_M, $t76)[1]); if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l5 + 56; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$l8 = 1;
} while (false);
$t80 = $l5 + 52; $t81 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
C854::f854($l0, ($l5 + 180) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
do {
do {
$t82 = ($l13 === 0);
if ($t82) { break 1; }
$t83 = $l13; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
C855::f855(($l5 + 156) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t83)[1]);
break 2;
} while (false);
C636::f636(($l5 + 156) & 0xFFFFFFFF, 1083368, 2);
} while (false);
do {
do {
$t84 = ($l7 === 0);
if ($t84) { break 1; }
$t85 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
C855::f855(($l5 + 168) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t85)[1]);
break 2;
} while (false);
C636::f636(($l5 + 168) & 0xFFFFFFFF, 1083368, 2);
} while (false);
C856::f856(($l5 + 180) & 0xFFFFFFFF, $l0);
$t86 = $l5 + 152; $t87 = 34; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l5 + 148; $t89 = 1087312; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l5 + 160; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l5 + 140; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l5 + 136; $t94 = 2; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 132; $t96 = 1081542; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l5 + 172; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l5 + 124; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l5 + 120; $t101 = 3; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l5 + 116; $t103 = 1086530; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l5 + 184; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l5 + 108; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l5 + 104; $t108 = 3; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l5 + 100; $t110 = 1086527; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l5 + 96; $t112 = 8; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l5 + 92; $t114 = 1083854; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l5 + 88; $t116 = 1; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l5 + 84; $t118 = 1083705; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l5 + 80; $t120 = 18; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l5 + 76; $t122 = 1085184; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5 + 72; $t124 = 1; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l5 + 68; $t126 = 1083705; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l5 + 64; $t128 = 14; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l5 + 60; $t130 = 1085096; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l5 + 56; $t132 = 2; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l5 + 52; $t134 = 1083852; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$l14 = 0;
$l8 = 4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t135 = (((($l5 + 52) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF); if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l12 = unpack('V', $__astroCompiler_M, $t135)[1];
$l14 = ($l12 + $l14) & 0xFFFFFFFF;
$t136 = ($l14 < $l12);
if ($t136) { break 3; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t137 = ($l8 !== 108);
if ($t137) { continue 1; }
break;
}
C146::f146(($l0 + 144) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF, $l14);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
C20::f20(($l5 + 168) & 0xFFFFFFFF);
C20::f20(($l5 + 156) & 0xFFFFFFFF);
} while (false);
$l7 = ((int)(($l11 !== 0))) & ((int)(($l10 !== 0)));
$l12 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t138 = ($l12 === $l8);
if ($t138) { break 2; }
do {
$l14 = ($l1 + $l8) & 0xFFFFFFFF;
$t139 = $l14; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$t140 = ord($__astroCompiler_M[$t139]);
if ($t140) { break 1; }
$t141 = (($l14 + 4) & 0xFFFFFFFF); if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l14 = ((unpack('V', $__astroCompiler_M, $t141)[1]) + 8) & 0xFFFFFFFF;
$t142 = C757::f757($l14, 1083672, 5);
$t143 = $t142;
if ($t143) { break 3; }
$t144 = C757::f757($l14, 1087346, 10);
$t145 = $t144;
if ($t145) { break 3; }
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = ($l10 + 8) & 0xFFFFFFFF;
$l2 = ($l0 + 144) & 0xFFFFFFFF;
$l17 = ((int)(($l11 === 0))) | ((int)(($l10 === 0)));
$l18 = (int)(($l3 === 0));
$l19 = $l18 | ((int)(($l12 !== $l8)));
$l20 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = ($l19 | $l9) & 1;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t146 = ($l1 === $l6);
if ($t146) { break 1; }
$l8 = ($l1 + 8) & 0xFFFFFFFF;
$t147 = $l1; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$t148 = ((ord($__astroCompiler_M[$t147])) === 0);
if ($t148) { break 2; }
$t149 = (($l1 + 4) & 0xFFFFFFFF); if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l14 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = $l14; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l14 + 4; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t150)[1], unpack('V', $__astroCompiler_M, $t151)[1]);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$t152 = ($l10 === 0);
if ($t152) { break 3; }
$t153 = $l5 + 72; $t154 = 1; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l5 + 68; $t156 = 1083705; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l5 + 64; $t158 = 18; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l5 + 60; $t160 = 1085120; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l5 + 56; $t162 = 2; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l5 + 52; $t164 = 1083852; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C772::f772($l0, $l14);
C11382::f11382($l2, 1084788, 2);
$l1 = $l8;
continue 6;
} while (false);
$t165 = (((($l4 ^ 4294967295) | $l20) & 1) === 0);
if ($t165) { break 3; }
break 10;
} while (false);
$t166 = (($l1 + 4) & 0xFFFFFFFF); if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l14 = unpack('V', $__astroCompiler_M, $t166)[1];
$l12 = ($l14 + 8) & 0xFFFFFFFF;
C844::f844(($l5 + 156) & 0xFFFFFFFF, $l12);
$t167 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087392);
$t168 = $t167;
if ($t168) { break 5; }
$t169 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087400);
$t170 = $t169;
if ($t170) { break 5; }
$t171 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087408);
$t172 = $t171;
if ($t172) { break 5; }
$t173 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087416);
$t174 = $t173;
if ($t174) { break 5; }
$t175 = $l0 + 447; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$t176 = ((ord($__astroCompiler_M[$t175])) === 0);
if ($t176) { break 3; }
$t177 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1085548);
$t178 = ($t177 === 0);
if ($t178) { break 3; }
break 5;
} while (false);
$t179 = $l5 + 72; $t180 = 1; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l5 + 68; $t182 = 1083705; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l5 + 64; $t184 = 18; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l5 + 60; $t186 = 1085120; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l5 + 56; $t188 = 2; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l5 + 52; $t190 = 1083852; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C772::f772($l0, $l14);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t191 = $l3; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l8 = unpack('V', $__astroCompiler_M, $t191)[1];
$l9 = (int)(($l8 === 0));
do {
$t192 = $l8;
if ($t192) { break 1; }
C809::f809(($l5 + 180) & 0xFFFFFFFF, $l3);
$t193 = $l5 + 72; $t194 = 4; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l5 + 68; $t196 = 1087527; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l5 + 184; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l5 + 60; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l5 + 56; $t201 = 21; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l5 + 52; $t203 = 1087506; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
continue 7;
} while (false);
C11382::f11382($l2, 1084788, 2);
continue 6;
} while (false);
$t204 = $l5 + 72; $t205 = 25; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l5 + 68; $t207 = 1087356; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l5 + 64; $t209 = 14; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l5 + 60; $t211 = 1085096; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l5 + 56; $t213 = 2; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$__astroCompiler_M[$t212] = chr($t213 & 255); $__astroCompiler_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroCompiler_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroCompiler_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l5 + 52; $t215 = 1083852; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255); $__astroCompiler_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroCompiler_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroCompiler_M[$t214 + 3] = chr(($t215 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
$t216 = $l0 + 452; $t217 = 1; if ($t216 < 0 || $t216 + 1 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255);
break 7;
} while (false);
$t218 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087436);
$t219 = $t218;
if ($t219) { break 2; }
$t220 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1086996);
$t221 = $t220;
if ($t221) { break 2; }
C3367::f3367(($l5 + 40) & 0xFFFFFFFF, ($l5 + 156) & 0xFFFFFFFF);
do {
$t222 = $l5 + 40; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$t223 = $l5 + 44; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$t224 = C3358::f3358(unpack('V', $__astroCompiler_M, $t222)[1], unpack('V', $__astroCompiler_M, $t223)[1], 1083602, 11);
$t225 = ($t224 === 0);
if ($t225) { break 1; }
$t226 = $l5 + 164; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = ((unpack('V', $__astroCompiler_M, $t226)[1]) !== 24);
if ($t227) { break 3; }
$t228 = $l5 + 160; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = C11702::f11702(unpack('V', $__astroCompiler_M, $t228)[1], 1087136, 24);
$t230 = $t229;
if ($t230) { break 3; }
} while (false);
do {
$t231 = ($l7 === 0);
if ($t231) { break 1; }
$t232 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087008);
$t233 = $t232;
if ($t233) { break 3; }
} while (false);
$t234 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1084248);
$l13 = $t234;
do {
do {
do {
do {
$t235 = ($l4 === 0);
if ($t235) { break 1; }
$t236 = $l13;
if ($t236) { break 2; }
} while (false);
$t237 = $l7;
if ($t237) { break 2; }
break 3;
} while (false);
$t238 = $l14; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l14 + 4; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t238)[1], unpack('V', $__astroCompiler_M, $t239)[1]);
$l20 = 1;
$t240 = $l5 + 72; $t241 = 1; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
$t242 = $l5 + 68; $t243 = 1083705; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l5 + 64; $t245 = 14; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l5 + 60; $t247 = 1085096; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$__astroCompiler_M[$t246] = chr($t247 & 255); $__astroCompiler_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroCompiler_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroCompiler_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l5 + 56; $t249 = 2; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l5 + 52; $t251 = 1083852; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255); $__astroCompiler_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroCompiler_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroCompiler_M[$t250 + 3] = chr(($t251 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C807::f807($l0, $l14);
C11382::f11382($l2, 1087602, 11);
$t252 = $l0 + 452; $t253 = 1; if ($t252 < 0 || $t252 + 1 > $__astroCompiler_N) __oob($t252);
$__astroCompiler_M[$t252] = chr($t253 & 255);
break 4;
} while (false);
$t254 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087444);
$t255 = ($t254 === 0);
if ($t255) { break 1; }
$t256 = $l17;
if ($t256) { break 3; }
$t257 = $l14; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$t258 = $l14 + 4; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t257)[1], unpack('V', $__astroCompiler_M, $t258)[1]);
$t259 = $l5 + 72; $t260 = 2; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l5 + 68; $t262 = 1087487; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l5 + 64; $t264 = 14; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l5 + 60; $t266 = 1085096; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l5 + 56; $t268 = 2; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l5 + 52; $t270 = 1083852; if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255); $__astroCompiler_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroCompiler_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroCompiler_M[$t269 + 3] = chr(($t270 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
do {
do {
$t271 = ($l3 === 0);
if ($t271) { break 1; }
do {
$t272 = $l3; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$t273 = unpack('V', $__astroCompiler_M, $t272)[1];
if ($t273) { break 1; }
C808::f808(($l5 + 168) & 0xFFFFFFFF, $l11, $l15);
C809::f809(($l5 + 180) & 0xFFFFFFFF, $l3);
C3367::f3367(($l5 + 8) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$l9 = 1;
$t274 = $l5 + 88; $t275 = 1; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l5 + 84; $t277 = 1085689; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
$t278 = $l5 + 72; $t279 = 1; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255); $__astroCompiler_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroCompiler_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroCompiler_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l5 + 68; $t281 = 1082335; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$__astroCompiler_M[$t280] = chr($t281 & 255); $__astroCompiler_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroCompiler_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroCompiler_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$t282 = $l5 + 56; $t283 = 1; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$__astroCompiler_M[$t282] = chr($t283 & 255); $__astroCompiler_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroCompiler_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroCompiler_M[$t282 + 3] = chr(($t283 >> 24) & 255);
$t284 = $l5 + 52; $t285 = 1085689; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$__astroCompiler_M[$t284] = chr($t285 & 255); $__astroCompiler_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroCompiler_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroCompiler_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$t286 = $l5 + 184; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
$t287 = $l5 + 76; $t288 = unpack('P', $__astroCompiler_M, $t286)[1]; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
__st64($__astroCompiler_M, $t287, $t288);
$t289 = $l5 + 8; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
$t290 = $l5 + 60; $t291 = unpack('P', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
C106::f106($l0, ($l5 + 52) & 0xFFFFFFFF);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
C140::f140(($l5 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
C808::f808(($l5 + 180) & 0xFFFFFFFF, $l11, $l15);
C3367::f3367(($l5 + 16) & 0xFFFFFFFF, ($l5 + 180) & 0xFFFFFFFF);
$t292 = $l5 + 72; $t293 = 1; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$__astroCompiler_M[$t292] = chr($t293 & 255); $__astroCompiler_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroCompiler_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroCompiler_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l5 + 68; $t295 = 1085689; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
$t296 = $l5 + 56; $t297 = 1; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l5 + 52; $t299 = 1085689; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$__astroCompiler_M[$t298] = chr($t299 & 255); $__astroCompiler_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroCompiler_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroCompiler_M[$t298 + 3] = chr(($t299 >> 24) & 255);
$t300 = $l5 + 16; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
$t301 = $l5 + 60; $t302 = unpack('P', $__astroCompiler_M, $t300)[1]; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
__st64($__astroCompiler_M, $t301, $t302);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C140::f140(($l5 + 180) & 0xFFFFFFFF);
break 2;
} while (false);
C808::f808(($l5 + 180) & 0xFFFFFFFF, $l11, $l15);
C3367::f3367($l5, ($l5 + 180) & 0xFFFFFFFF);
$t303 = $l5 + 72; $t304 = 1; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l5 + 68; $t306 = 1085689; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$__astroCompiler_M[$t305] = chr($t306 & 255); $__astroCompiler_M[$t305 + 1] = chr(($t306 >> 8) & 255); $__astroCompiler_M[$t305 + 2] = chr(($t306 >> 16) & 255); $__astroCompiler_M[$t305 + 3] = chr(($t306 >> 24) & 255);
$t307 = $l5 + 56; $t308 = 1; if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$__astroCompiler_M[$t307] = chr($t308 & 255); $__astroCompiler_M[$t307 + 1] = chr(($t308 >> 8) & 255); $__astroCompiler_M[$t307 + 2] = chr(($t308 >> 16) & 255); $__astroCompiler_M[$t307 + 3] = chr(($t308 >> 24) & 255);
$t309 = $l5 + 52; $t310 = 1085689; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
$t311 = $l5; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l5 + 60; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C140::f140(($l5 + 180) & 0xFFFFFFFF);
} while (false);
C11382::f11382($l2, 1081542, 2);
C793::f793($l0, $l16);
C11382::f11382($l2, 1087489, 17);
break 3;
} while (false);
do {
$t314 = ($l3 === 0);
if ($t314) { break 1; }
$t315 = $l3; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$t316 = unpack('V', $__astroCompiler_M, $t315)[1];
if ($t316) { break 1; }
do {
do {
$t317 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087008);
$t318 = ($t317 === 0);
if ($t318) { break 1; }
C809::f809(($l5 + 168) & 0xFFFFFFFF, $l3);
$t319 = $l5 + 176; if ($t319 < 0 || $t319 + 4 > $__astroCompiler_N) __oob($t319);
$l8 = unpack('V', $__astroCompiler_M, $t319)[1];
$t320 = $l5 + 172; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$l12 = unpack('V', $__astroCompiler_M, $t320)[1];
$t321 = $l14; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
$t322 = $l14 + 4; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t321)[1], unpack('V', $__astroCompiler_M, $t322)[1]);
do {
do {
do {
do {
$t323 = $l14 + 16; if ($t323 < 0 || $t323 + 1 > $__astroCompiler_N) __oob($t323);
$l10 = ord($__astroCompiler_M[$t323]);
$t324 = $l10;
if ($t324 === 0) { break 3; } elseif ($t324 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t325 = ($l10 !== 255);
if ($t325) { break 1; }
$t326 = $l5 + 72; $t327 = 1; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$__astroCompiler_M[$t326] = chr($t327 & 255); $__astroCompiler_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroCompiler_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroCompiler_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l5 + 68; $t329 = 1085689; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$__astroCompiler_M[$t328] = chr($t329 & 255); $__astroCompiler_M[$t328 + 1] = chr(($t329 >> 8) & 255); $__astroCompiler_M[$t328 + 2] = chr(($t329 >> 16) & 255); $__astroCompiler_M[$t328 + 3] = chr(($t329 >> 24) & 255);
$t330 = $l5 + 64; $t331 = $l8; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$__astroCompiler_M[$t330] = chr($t331 & 255); $__astroCompiler_M[$t330 + 1] = chr(($t331 >> 8) & 255); $__astroCompiler_M[$t330 + 2] = chr(($t331 >> 16) & 255); $__astroCompiler_M[$t330 + 3] = chr(($t331 >> 24) & 255);
$t332 = $l5 + 60; $t333 = $l12; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$__astroCompiler_M[$t332] = chr($t333 & 255); $__astroCompiler_M[$t332 + 1] = chr(($t333 >> 8) & 255); $__astroCompiler_M[$t332 + 2] = chr(($t333 >> 16) & 255); $__astroCompiler_M[$t332 + 3] = chr(($t333 >> 24) & 255);
$t334 = $l5 + 56; $t335 = 8; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$__astroCompiler_M[$t334] = chr($t335 & 255); $__astroCompiler_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroCompiler_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroCompiler_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l5 + 52; $t337 = 1087381; if ($t336 < 0 || $t336 + 4 > $__astroCompiler_N) __oob($t336);
$__astroCompiler_M[$t336] = chr($t337 & 255); $__astroCompiler_M[$t336 + 1] = chr(($t337 >> 8) & 255); $__astroCompiler_M[$t336 + 2] = chr(($t337 >> 16) & 255); $__astroCompiler_M[$t336 + 3] = chr(($t337 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
break 4;
} while (false);
$t338 = $l5 + 72; $t339 = 1; if ($t338 < 0 || $t338 + 4 > $__astroCompiler_N) __oob($t338);
$__astroCompiler_M[$t338] = chr($t339 & 255); $__astroCompiler_M[$t338 + 1] = chr(($t339 >> 8) & 255); $__astroCompiler_M[$t338 + 2] = chr(($t339 >> 16) & 255); $__astroCompiler_M[$t338 + 3] = chr(($t339 >> 24) & 255);
$t340 = $l5 + 68; $t341 = 1085689; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$__astroCompiler_M[$t340] = chr($t341 & 255); $__astroCompiler_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroCompiler_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroCompiler_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l5 + 64; $t343 = $l8; if ($t342 < 0 || $t342 + 4 > $__astroCompiler_N) __oob($t342);
$__astroCompiler_M[$t342] = chr($t343 & 255); $__astroCompiler_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroCompiler_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroCompiler_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$t344 = $l5 + 60; $t345 = $l12; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$__astroCompiler_M[$t344] = chr($t345 & 255); $__astroCompiler_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroCompiler_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroCompiler_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l5 + 56; $t347 = 8; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$__astroCompiler_M[$t346] = chr($t347 & 255); $__astroCompiler_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroCompiler_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroCompiler_M[$t346 + 3] = chr(($t347 >> 24) & 255);
$t348 = $l5 + 52; $t349 = 1087381; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$__astroCompiler_M[$t348] = chr($t349 & 255); $__astroCompiler_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroCompiler_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroCompiler_M[$t348 + 3] = chr(($t349 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
break 3;
} while (false);
$t350 = $l5 + 72; $t351 = 2; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$__astroCompiler_M[$t350] = chr($t351 & 255); $__astroCompiler_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroCompiler_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroCompiler_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$t352 = $l5 + 68; $t353 = 1087618; if ($t352 < 0 || $t352 + 4 > $__astroCompiler_N) __oob($t352);
$__astroCompiler_M[$t352] = chr($t353 & 255); $__astroCompiler_M[$t352 + 1] = chr(($t353 >> 8) & 255); $__astroCompiler_M[$t352 + 2] = chr(($t353 >> 16) & 255); $__astroCompiler_M[$t352 + 3] = chr(($t353 >> 24) & 255);
$t354 = $l5 + 64; $t355 = 14; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$__astroCompiler_M[$t354] = chr($t355 & 255); $__astroCompiler_M[$t354 + 1] = chr(($t355 >> 8) & 255); $__astroCompiler_M[$t354 + 2] = chr(($t355 >> 16) & 255); $__astroCompiler_M[$t354 + 3] = chr(($t355 >> 24) & 255);
$t356 = $l5 + 60; $t357 = 1085096; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
$__astroCompiler_M[$t356] = chr($t357 & 255); $__astroCompiler_M[$t356 + 1] = chr(($t357 >> 8) & 255); $__astroCompiler_M[$t356 + 2] = chr(($t357 >> 16) & 255); $__astroCompiler_M[$t356 + 3] = chr(($t357 >> 24) & 255);
$t358 = $l5 + 56; $t359 = 2; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$__astroCompiler_M[$t358] = chr($t359 & 255); $__astroCompiler_M[$t358 + 1] = chr(($t359 >> 8) & 255); $__astroCompiler_M[$t358 + 2] = chr(($t359 >> 16) & 255); $__astroCompiler_M[$t358 + 3] = chr(($t359 >> 24) & 255);
$t360 = $l5 + 52; $t361 = 1083852; if ($t360 < 0 || $t360 + 4 > $__astroCompiler_N) __oob($t360);
$__astroCompiler_M[$t360] = chr($t361 & 255); $__astroCompiler_M[$t360 + 1] = chr(($t361 >> 8) & 255); $__astroCompiler_M[$t360 + 2] = chr(($t361 >> 16) & 255); $__astroCompiler_M[$t360 + 3] = chr(($t361 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
$t362 = $l14 + 20; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
C793::f793($l0, ((unpack('V', $__astroCompiler_M, $t362)[1]) + 8) & 0xFFFFFFFF);
$t363 = $l5 + 72; $t364 = 12; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$__astroCompiler_M[$t363] = chr($t364 & 255); $__astroCompiler_M[$t363 + 1] = chr(($t364 >> 8) & 255); $__astroCompiler_M[$t363 + 2] = chr(($t364 >> 16) & 255); $__astroCompiler_M[$t363 + 3] = chr(($t364 >> 24) & 255);
$t365 = $l5 + 68; $t366 = 1087632; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$__astroCompiler_M[$t365] = chr($t366 & 255); $__astroCompiler_M[$t365 + 1] = chr(($t366 >> 8) & 255); $__astroCompiler_M[$t365 + 2] = chr(($t366 >> 16) & 255); $__astroCompiler_M[$t365 + 3] = chr(($t366 >> 24) & 255);
$t367 = $l5 + 64; $t368 = $l8; if ($t367 < 0 || $t367 + 4 > $__astroCompiler_N) __oob($t367);
$__astroCompiler_M[$t367] = chr($t368 & 255); $__astroCompiler_M[$t367 + 1] = chr(($t368 >> 8) & 255); $__astroCompiler_M[$t367 + 2] = chr(($t368 >> 16) & 255); $__astroCompiler_M[$t367 + 3] = chr(($t368 >> 24) & 255);
$t369 = $l5 + 60; $t370 = $l12; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l5 + 56; $t372 = 12; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$__astroCompiler_M[$t371] = chr($t372 & 255); $__astroCompiler_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroCompiler_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroCompiler_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l5 + 52; $t374 = 1087620; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$__astroCompiler_M[$t373] = chr($t374 & 255); $__astroCompiler_M[$t373 + 1] = chr(($t374 >> 8) & 255); $__astroCompiler_M[$t373 + 2] = chr(($t374 >> 16) & 255); $__astroCompiler_M[$t373 + 3] = chr(($t374 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t375 = $l14 + 20; if ($t375 < 0 || $t375 + 4 > $__astroCompiler_N) __oob($t375);
$l14 = unpack('V', $__astroCompiler_M, $t375)[1];
$t376 = $l14 + 12; if ($t376 < 0 || $t376 + 4 > $__astroCompiler_N) __oob($t376);
$l10 = unpack('V', $__astroCompiler_M, $t376)[1];
$t377 = ($l10 === 0);
if ($t377) { break 1; }
$t378 = $l14 + 8; if ($t378 < 0 || $t378 + 4 > $__astroCompiler_N) __oob($t378);
C848::f848(($l5 + 180) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t378)[1], $l10);
C3367::f3367(($l5 + 32) & 0xFFFFFFFF, ($l5 + 180) & 0xFFFFFFFF);
$t379 = $l5 + 88; $t380 = 1; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$__astroCompiler_M[$t379] = chr($t380 & 255); $__astroCompiler_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroCompiler_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroCompiler_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = $l5 + 84; $t382 = 1085689; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$__astroCompiler_M[$t381] = chr($t382 & 255); $__astroCompiler_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroCompiler_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroCompiler_M[$t381 + 3] = chr(($t382 >> 24) & 255);
$t383 = $l5 + 80; $t384 = $l8; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$__astroCompiler_M[$t383] = chr($t384 & 255); $__astroCompiler_M[$t383 + 1] = chr(($t384 >> 8) & 255); $__astroCompiler_M[$t383 + 2] = chr(($t384 >> 16) & 255); $__astroCompiler_M[$t383 + 3] = chr(($t384 >> 24) & 255);
$t385 = $l5 + 76; $t386 = $l12; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$__astroCompiler_M[$t385] = chr($t386 & 255); $__astroCompiler_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroCompiler_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroCompiler_M[$t385 + 3] = chr(($t386 >> 24) & 255);
$t387 = $l5 + 72; $t388 = 1; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$__astroCompiler_M[$t387] = chr($t388 & 255); $__astroCompiler_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroCompiler_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroCompiler_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l5 + 68; $t390 = 1082335; if ($t389 < 0 || $t389 + 4 > $__astroCompiler_N) __oob($t389);
$__astroCompiler_M[$t389] = chr($t390 & 255); $__astroCompiler_M[$t389 + 1] = chr(($t390 >> 8) & 255); $__astroCompiler_M[$t389 + 2] = chr(($t390 >> 16) & 255); $__astroCompiler_M[$t389 + 3] = chr(($t390 >> 24) & 255);
$t391 = $l5 + 56; $t392 = 8; if ($t391 < 0 || $t391 + 4 > $__astroCompiler_N) __oob($t391);
$__astroCompiler_M[$t391] = chr($t392 & 255); $__astroCompiler_M[$t391 + 1] = chr(($t392 >> 8) & 255); $__astroCompiler_M[$t391 + 2] = chr(($t392 >> 16) & 255); $__astroCompiler_M[$t391 + 3] = chr(($t392 >> 24) & 255);
$t393 = $l5 + 52; $t394 = 1087381; if ($t393 < 0 || $t393 + 4 > $__astroCompiler_N) __oob($t393);
$__astroCompiler_M[$t393] = chr($t394 & 255); $__astroCompiler_M[$t393 + 1] = chr(($t394 >> 8) & 255); $__astroCompiler_M[$t393 + 2] = chr(($t394 >> 16) & 255); $__astroCompiler_M[$t393 + 3] = chr(($t394 >> 24) & 255);
$t395 = $l5 + 32; if ($t395 < 0 || $t395 + 8 > $__astroCompiler_N) __oob($t395);
$t396 = $l5 + 60; $t397 = unpack('P', $__astroCompiler_M, $t395)[1]; if ($t396 < 0 || $t396 + 8 > $__astroCompiler_N) __oob($t396);
__st64($__astroCompiler_M, $t396, $t397);
C106::f106($l0, ($l5 + 52) & 0xFFFFFFFF);
C140::f140(($l5 + 180) & 0xFFFFFFFF);
break 2;
} while (false);
$t398 = $l5 + 72; $t399 = 1; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$__astroCompiler_M[$t398] = chr($t399 & 255); $__astroCompiler_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroCompiler_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroCompiler_M[$t398 + 3] = chr(($t399 >> 24) & 255);
$t400 = $l5 + 68; $t401 = 1085689; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$__astroCompiler_M[$t400] = chr($t401 & 255); $__astroCompiler_M[$t400 + 1] = chr(($t401 >> 8) & 255); $__astroCompiler_M[$t400 + 2] = chr(($t401 >> 16) & 255); $__astroCompiler_M[$t400 + 3] = chr(($t401 >> 24) & 255);
$t402 = $l5 + 64; $t403 = $l8; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$__astroCompiler_M[$t402] = chr($t403 & 255); $__astroCompiler_M[$t402 + 1] = chr(($t403 >> 8) & 255); $__astroCompiler_M[$t402 + 2] = chr(($t403 >> 16) & 255); $__astroCompiler_M[$t402 + 3] = chr(($t403 >> 24) & 255);
$t404 = $l5 + 60; $t405 = $l12; if ($t404 < 0 || $t404 + 4 > $__astroCompiler_N) __oob($t404);
$__astroCompiler_M[$t404] = chr($t405 & 255); $__astroCompiler_M[$t404 + 1] = chr(($t405 >> 8) & 255); $__astroCompiler_M[$t404 + 2] = chr(($t405 >> 16) & 255); $__astroCompiler_M[$t404 + 3] = chr(($t405 >> 24) & 255);
$t406 = $l5 + 56; $t407 = 8; if ($t406 < 0 || $t406 + 4 > $__astroCompiler_N) __oob($t406);
$__astroCompiler_M[$t406] = chr($t407 & 255); $__astroCompiler_M[$t406 + 1] = chr(($t407 >> 8) & 255); $__astroCompiler_M[$t406 + 2] = chr(($t407 >> 16) & 255); $__astroCompiler_M[$t406 + 3] = chr(($t407 >> 24) & 255);
$t408 = $l5 + 52; $t409 = 1087381; if ($t408 < 0 || $t408 + 4 > $__astroCompiler_N) __oob($t408);
$__astroCompiler_M[$t408] = chr($t409 & 255); $__astroCompiler_M[$t408 + 1] = chr(($t409 >> 8) & 255); $__astroCompiler_M[$t408 + 2] = chr(($t409 >> 16) & 255); $__astroCompiler_M[$t408 + 3] = chr(($t409 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
} while (false);
C20::f20(($l5 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
$t410 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087444);
$t411 = ($t410 === 0);
if ($t411) { break 2; }
C809::f809(($l5 + 180) & 0xFFFFFFFF, $l3);
$t412 = $l5 + 188; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$l8 = unpack('V', $__astroCompiler_M, $t412)[1];
$t413 = $l5 + 184; if ($t413 < 0 || $t413 + 4 > $__astroCompiler_N) __oob($t413);
$l12 = unpack('V', $__astroCompiler_M, $t413)[1];
$t414 = $l14; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$t415 = $l14 + 4; if ($t415 < 0 || $t415 + 4 > $__astroCompiler_N) __oob($t415);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t414)[1], unpack('V', $__astroCompiler_M, $t415)[1]);
do {
do {
$t416 = $l14 + 16; if ($t416 < 0 || $t416 + 1 > $__astroCompiler_N) __oob($t416);
$t417 = ((ord($__astroCompiler_M[$t416])) === 1);
if ($t417) { break 1; }
$t418 = $l5 + 72; $t419 = 1; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$__astroCompiler_M[$t418] = chr($t419 & 255); $__astroCompiler_M[$t418 + 1] = chr(($t419 >> 8) & 255); $__astroCompiler_M[$t418 + 2] = chr(($t419 >> 16) & 255); $__astroCompiler_M[$t418 + 3] = chr(($t419 >> 24) & 255);
$t420 = $l5 + 68; $t421 = 1085689; if ($t420 < 0 || $t420 + 4 > $__astroCompiler_N) __oob($t420);
$__astroCompiler_M[$t420] = chr($t421 & 255); $__astroCompiler_M[$t420 + 1] = chr(($t421 >> 8) & 255); $__astroCompiler_M[$t420 + 2] = chr(($t421 >> 16) & 255); $__astroCompiler_M[$t420 + 3] = chr(($t421 >> 24) & 255);
$t422 = $l5 + 64; $t423 = $l8; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$__astroCompiler_M[$t422] = chr($t423 & 255); $__astroCompiler_M[$t422 + 1] = chr(($t423 >> 8) & 255); $__astroCompiler_M[$t422 + 2] = chr(($t423 >> 16) & 255); $__astroCompiler_M[$t422 + 3] = chr(($t423 >> 24) & 255);
$t424 = $l5 + 60; $t425 = $l12; if ($t424 < 0 || $t424 + 4 > $__astroCompiler_N) __oob($t424);
$__astroCompiler_M[$t424] = chr($t425 & 255); $__astroCompiler_M[$t424 + 1] = chr(($t425 >> 8) & 255); $__astroCompiler_M[$t424 + 2] = chr(($t425 >> 16) & 255); $__astroCompiler_M[$t424 + 3] = chr(($t425 >> 24) & 255);
$t426 = $l5 + 56; $t427 = 8; if ($t426 < 0 || $t426 + 4 > $__astroCompiler_N) __oob($t426);
$__astroCompiler_M[$t426] = chr($t427 & 255); $__astroCompiler_M[$t426 + 1] = chr(($t427 >> 8) & 255); $__astroCompiler_M[$t426 + 2] = chr(($t427 >> 16) & 255); $__astroCompiler_M[$t426 + 3] = chr(($t427 >> 24) & 255);
$t428 = $l5 + 52; $t429 = 1087381; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$__astroCompiler_M[$t428] = chr($t429 & 255); $__astroCompiler_M[$t428 + 1] = chr(($t429 >> 8) & 255); $__astroCompiler_M[$t428 + 2] = chr(($t429 >> 16) & 255); $__astroCompiler_M[$t428 + 3] = chr(($t429 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
$t430 = $l5 + 72; $t431 = 3; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
$__astroCompiler_M[$t430] = chr($t431 & 255); $__astroCompiler_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroCompiler_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroCompiler_M[$t430 + 3] = chr(($t431 >> 24) & 255);
$t432 = $l5 + 68; $t433 = 1087581; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$__astroCompiler_M[$t432] = chr($t433 & 255); $__astroCompiler_M[$t432 + 1] = chr(($t433 >> 8) & 255); $__astroCompiler_M[$t432 + 2] = chr(($t433 >> 16) & 255); $__astroCompiler_M[$t432 + 3] = chr(($t433 >> 24) & 255);
$t434 = $l5 + 64; $t435 = 14; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$__astroCompiler_M[$t434] = chr($t435 & 255); $__astroCompiler_M[$t434 + 1] = chr(($t435 >> 8) & 255); $__astroCompiler_M[$t434 + 2] = chr(($t435 >> 16) & 255); $__astroCompiler_M[$t434 + 3] = chr(($t435 >> 24) & 255);
$t436 = $l5 + 60; $t437 = 1085096; if ($t436 < 0 || $t436 + 4 > $__astroCompiler_N) __oob($t436);
$__astroCompiler_M[$t436] = chr($t437 & 255); $__astroCompiler_M[$t436 + 1] = chr(($t437 >> 8) & 255); $__astroCompiler_M[$t436 + 2] = chr(($t437 >> 16) & 255); $__astroCompiler_M[$t436 + 3] = chr(($t437 >> 24) & 255);
$t438 = $l5 + 56; $t439 = 2; if ($t438 < 0 || $t438 + 4 > $__astroCompiler_N) __oob($t438);
$__astroCompiler_M[$t438] = chr($t439 & 255); $__astroCompiler_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroCompiler_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroCompiler_M[$t438 + 3] = chr(($t439 >> 24) & 255);
$t440 = $l5 + 52; $t441 = 1083852; if ($t440 < 0 || $t440 + 4 > $__astroCompiler_N) __oob($t440);
$__astroCompiler_M[$t440] = chr($t441 & 255); $__astroCompiler_M[$t440 + 1] = chr(($t441 >> 8) & 255); $__astroCompiler_M[$t440 + 2] = chr(($t441 >> 16) & 255); $__astroCompiler_M[$t440 + 3] = chr(($t441 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
$t442 = $l14 + 20; if ($t442 < 0 || $t442 + 4 > $__astroCompiler_N) __oob($t442);
C793::f793($l0, ((unpack('V', $__astroCompiler_M, $t442)[1]) + 8) & 0xFFFFFFFF);
$t443 = $l5 + 80; $t444 = 18; if ($t443 < 0 || $t443 + 4 > $__astroCompiler_N) __oob($t443);
$__astroCompiler_M[$t443] = chr($t444 & 255); $__astroCompiler_M[$t443 + 1] = chr(($t444 >> 8) & 255); $__astroCompiler_M[$t443 + 2] = chr(($t444 >> 16) & 255); $__astroCompiler_M[$t443 + 3] = chr(($t444 >> 24) & 255);
$t445 = $l5 + 76; $t446 = 1087584; if ($t445 < 0 || $t445 + 4 > $__astroCompiler_N) __oob($t445);
$__astroCompiler_M[$t445] = chr($t446 & 255); $__astroCompiler_M[$t445 + 1] = chr(($t446 >> 8) & 255); $__astroCompiler_M[$t445 + 2] = chr(($t446 >> 16) & 255); $__astroCompiler_M[$t445 + 3] = chr(($t446 >> 24) & 255);
$t447 = $l5 + 72; $t448 = $l8; if ($t447 < 0 || $t447 + 4 > $__astroCompiler_N) __oob($t447);
$__astroCompiler_M[$t447] = chr($t448 & 255); $__astroCompiler_M[$t447 + 1] = chr(($t448 >> 8) & 255); $__astroCompiler_M[$t447 + 2] = chr(($t448 >> 16) & 255); $__astroCompiler_M[$t447 + 3] = chr(($t448 >> 24) & 255);
$t449 = $l5 + 68; $t450 = $l12; if ($t449 < 0 || $t449 + 4 > $__astroCompiler_N) __oob($t449);
$__astroCompiler_M[$t449] = chr($t450 & 255); $__astroCompiler_M[$t449 + 1] = chr(($t450 >> 8) & 255); $__astroCompiler_M[$t449 + 2] = chr(($t450 >> 16) & 255); $__astroCompiler_M[$t449 + 3] = chr(($t450 >> 24) & 255);
$t451 = $l5 + 64; $t452 = 3; if ($t451 < 0 || $t451 + 4 > $__astroCompiler_N) __oob($t451);
$__astroCompiler_M[$t451] = chr($t452 & 255); $__astroCompiler_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroCompiler_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroCompiler_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = $l5 + 60; $t454 = 1086527; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$__astroCompiler_M[$t453] = chr($t454 & 255); $__astroCompiler_M[$t453 + 1] = chr(($t454 >> 8) & 255); $__astroCompiler_M[$t453 + 2] = chr(($t454 >> 16) & 255); $__astroCompiler_M[$t453 + 3] = chr(($t454 >> 24) & 255);
$t455 = $l5 + 56; $t456 = 1; if ($t455 < 0 || $t455 + 4 > $__astroCompiler_N) __oob($t455);
$__astroCompiler_M[$t455] = chr($t456 & 255); $__astroCompiler_M[$t455 + 1] = chr(($t456 >> 8) & 255); $__astroCompiler_M[$t455 + 2] = chr(($t456 >> 16) & 255); $__astroCompiler_M[$t455 + 3] = chr(($t456 >> 24) & 255);
$t457 = $l5 + 52; $t458 = 1080236; if ($t457 < 0 || $t457 + 4 > $__astroCompiler_N) __oob($t457);
$__astroCompiler_M[$t457] = chr($t458 & 255); $__astroCompiler_M[$t457 + 1] = chr(($t458 >> 8) & 255); $__astroCompiler_M[$t457 + 2] = chr(($t458 >> 16) & 255); $__astroCompiler_M[$t457 + 3] = chr(($t458 >> 24) & 255);
$l14 = 0;
$l8 = 4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t459 = (((($l5 + 52) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF); if ($t459 < 0 || $t459 + 4 > $__astroCompiler_N) __oob($t459);
$l12 = unpack('V', $__astroCompiler_M, $t459)[1];
$l14 = ($l12 + $l14) & 0xFFFFFFFF;
$t460 = ($l14 < $l12);
if ($t460) { break 7; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t461 = ($l8 !== 36);
if ($t461) { continue 1; }
break;
}
C142::f142($l2, ($l5 + 52) & 0xFFFFFFFF, $l14);
} while (false);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
} while (false);
$l9 = 1;
break 3;
} while (false);
do {
$t462 = C631::f631(($l5 + 156) & 0xFFFFFFFF, 1087160);
$t463 = $t462;
if ($t463) { break 1; }
C844::f844(($l5 + 52) & 0xFFFFFFFF, $l12);
C3367::f3367(($l5 + 24) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t464 = $l5 + 24; if ($t464 < 0 || $t464 + 4 > $__astroCompiler_N) __oob($t464);
$t465 = $l5 + 28; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
C940::f940($l0, $l14, unpack('V', $__astroCompiler_M, $t464)[1], unpack('V', $__astroCompiler_M, $t465)[1]);
C140::f140(($l5 + 52) & 0xFFFFFFFF);
C140::f140(($l5 + 156) & 0xFFFFFFFF);
$l1 = $l8;
continue 2;
} while (false);
break;
}
C940::f940($l0, $l14, 1087452, 35);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
C140::f140(($l5 + 156) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11809::f11809(1083200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1083200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t466 = ($l18 | $l9) & 1;
if ($t466) { break 1; }
do {
$t467 = $l3; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$t468 = unpack('V', $__astroCompiler_M, $t467)[1];
if ($t468) { break 1; }
C809::f809(($l5 + 180) & 0xFFFFFFFF, $l3);
$t469 = $l5 + 72; $t470 = 1; if ($t469 < 0 || $t469 + 4 > $__astroCompiler_N) __oob($t469);
$__astroCompiler_M[$t469] = chr($t470 & 255); $__astroCompiler_M[$t469 + 1] = chr(($t470 >> 8) & 255); $__astroCompiler_M[$t469 + 2] = chr(($t470 >> 16) & 255); $__astroCompiler_M[$t469 + 3] = chr(($t470 >> 24) & 255);
$t471 = $l5 + 68; $t472 = 1085689; if ($t471 < 0 || $t471 + 4 > $__astroCompiler_N) __oob($t471);
$__astroCompiler_M[$t471] = chr($t472 & 255); $__astroCompiler_M[$t471 + 1] = chr(($t472 >> 8) & 255); $__astroCompiler_M[$t471 + 2] = chr(($t472 >> 16) & 255); $__astroCompiler_M[$t471 + 3] = chr(($t472 >> 24) & 255);
$t473 = $l5 + 184; if ($t473 < 0 || $t473 + 8 > $__astroCompiler_N) __oob($t473);
$t474 = $l5 + 60; $t475 = unpack('P', $__astroCompiler_M, $t473)[1]; if ($t474 < 0 || $t474 + 8 > $__astroCompiler_N) __oob($t474);
__st64($__astroCompiler_M, $t474, $t475);
$t476 = $l5 + 56; $t477 = 8; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$__astroCompiler_M[$t476] = chr($t477 & 255); $__astroCompiler_M[$t476 + 1] = chr(($t477 >> 8) & 255); $__astroCompiler_M[$t476 + 2] = chr(($t477 >> 16) & 255); $__astroCompiler_M[$t476 + 3] = chr(($t477 >> 24) & 255);
$t478 = $l5 + 52; $t479 = 1087381; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$__astroCompiler_M[$t478] = chr($t479 & 255); $__astroCompiler_M[$t478 + 1] = chr(($t479 >> 8) & 255); $__astroCompiler_M[$t478 + 2] = chr(($t479 >> 16) & 255); $__astroCompiler_M[$t478 + 3] = chr(($t479 >> 24) & 255);
C104::f104($l0, ($l5 + 52) & 0xFFFFFFFF);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
break 2;
} while (false);
C810::f810(($l5 + 180) & 0xFFFFFFFF, $l3);
$t480 = $l5 + 184; if ($t480 < 0 || $t480 + 8 > $__astroCompiler_N) __oob($t480);
$t481 = $l5 + 60; $t482 = unpack('P', $__astroCompiler_M, $t480)[1]; if ($t481 < 0 || $t481 + 8 > $__astroCompiler_N) __oob($t481);
__st64($__astroCompiler_M, $t481, $t482);
$t483 = $l5 + 56; $t484 = 1; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
$__astroCompiler_M[$t483] = chr($t484 & 255); $__astroCompiler_M[$t483 + 1] = chr(($t484 >> 8) & 255); $__astroCompiler_M[$t483 + 2] = chr(($t484 >> 16) & 255); $__astroCompiler_M[$t483 + 3] = chr(($t484 >> 24) & 255);
$t485 = $l5 + 52; $t486 = 1082335; if ($t485 < 0 || $t485 + 4 > $__astroCompiler_N) __oob($t485);
$__astroCompiler_M[$t485] = chr($t486 & 255); $__astroCompiler_M[$t485 + 1] = chr(($t486 >> 8) & 255); $__astroCompiler_M[$t485 + 2] = chr(($t486 >> 16) & 255); $__astroCompiler_M[$t485 + 3] = chr(($t486 >> 24) & 255);
C102::f102($l0, ($l5 + 52) & 0xFFFFFFFF);
C20::f20(($l5 + 180) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l5 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
