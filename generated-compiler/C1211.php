<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1211 {
public static function f1211($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l6);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = $l8 >> (3 & 31);
$l10 = (($l7 < 8)) ? $l7 : (__mul32($l9, 7));
$t3 = ($l2 <= ($l10 >> (1 & 31)));
if ($t3) { break 2; }
do {
do {
$l8 = ($l10 + 1) & 0xFFFFFFFF;
$l2 = (($l2 > $l8)) ? $l2 : $l8;
$t4 = ($l2 < 15);
if ($t4) { break 1; }
$t5 = ($l2 > 536870911);
if ($t5) { break 3; }
$l2 = (1 << (((32 - (__clz32((((__divu((($l2 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = (($l2 < 4)) ? 4 : ((($l2 & 8) + 8) & 0xFFFFFFFF);
} while (false);
C1212::f1212(($l5 + 84) & 0xFFFFFFFF, 28, 8, $l2);
do {
do {
$t6 = $l5 + 84; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l7 === 0);
if ($t7) { break 1; }
$t8 = $l5 + 92; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$l10 = ($l1 + 16) & 0xFFFFFFFF;
$t9 = $l5 + 88; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
C5362::f5362(($l5 + 16) & 0xFFFFFFFF, $l10, $l7, $l6);
do {
$t10 = $l5 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l9;
if ($t11) { break 1; }
$t12 = ($l4 === 0);
if ($t12) { break 8; }
C11732::f11732($l7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = $l5 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === $l6);
if ($t14) { break 1; }
$t15 = C7232::f7232($l4, 28, 8, 8);
$l2 = $t15;
C1212::f1212(($l5 + 84) & 0xFFFFFFFF, 28, 8, $l2);
$t16 = $l5 + 92; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
} while (false);
$t17 = $l5 + 68; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 56; $t20 = ($l9 + $l8) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l4 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t21 = $l5 + 60; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 64; $t24 = (($l4 < 8)) ? $l4 : (__mul32(($l2 >> (3 & 31)), 7)); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C7231::f7231(($l5 + 8) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
do {
$t25 = $l5 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l2 === 0);
if ($t26) { break 1; }
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__fill($__astroCompiler_M, unpack('V', $__astroCompiler_M, $t27)[1], 255, $l2);
} while (false);
$t28 = $l5 + 64; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 60; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l5 + 56; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l8 === 0);
if ($t31) { break 7; }
$t32 = $l5 + 68; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 52; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 48; $t36 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 44; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 40; $t40 = $l8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 32; $t42 = 34359738396; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l5 + 28; $t44 = $l10; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l2 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l2; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l13 = unpack('P', $__astroCompiler_M, $t46)[1];
$t47 = $l1 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l9 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 72; $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 68; $t51 = $l9; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5 + 64; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l5 + 56; $t55 = ($l13 ^ -1) & -9187201950435737472; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$l11 = ($l5 + 40) & 0xFFFFFFFF;
break 2;
} while (false);
C1213::f1213($l4);
break 5;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t56 = ($l9 === 0);
if ($t56) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214($l5, ($l5 + 56) & 0xFFFFFFFF);
$t57 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = (unpack('V', $__astroCompiler_M, $t57)[1]) & 1;
if ($t58) { break 3; }
$t59 = $l5 + 72; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l2 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 72; $t61 = ($l2 + 8) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5 + 64; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l5 + 64; $t64 = ((unpack('V', $__astroCompiler_M, $t62)[1]) + 8) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 8; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l5 + 56; $t67 = ((unpack('P', $__astroCompiler_M, $t65)[1]) ^ -1) & -9187201950435737472; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l1 + 12; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l5 + 52; $t70 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l5 + 48; $t72 = ($l6 - $l2) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C3381::f3381($l1, $l11, 4);
$t73 = $l5 + 44; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('V', $__astroCompiler_M, $t73)[1]) === 0);
if ($t74) { break 5; }
$t75 = $l5 + 32; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l5 + 36; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
C1215::f1215($l11, unpack('V', $__astroCompiler_M, $t75)[1], unpack('V', $__astroCompiler_M, $t76)[1]);
break 5;
} while (false);
$t77 = $l5 + 4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l2 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l5 + 68; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l9 = ((unpack('V', $__astroCompiler_M, $t78)[1]) + 4294967295) & 0xFFFFFFFF;
$t79 = $l5 + 68; $t80 = $l9; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l5 + 64; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l4 = ($l2 + (unpack('V', $__astroCompiler_M, $t81)[1])) & 0xFFFFFFFF;
$t82 = C1216::f1216($l5, $l1, $l4);
$l13 = $t82;
$t83 = C1217::f1217($l11, $l13);
$l2 = $t83;
$l10 = (($l13 & 0xFFFFFFFF)) >> (25 & 31);
$t84 = (($l8 + $l2) & 0xFFFFFFFF); $t85 = $l10; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = (((($l8 + ($l7 & (($l2 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t87 = $l10; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$l2 = ((($l8 + (__mul32($l2, 4294967268))) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$t88 = $l1; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l4 = ((((unpack('V', $__astroCompiler_M, $t88)[1]) + (__mul32($l4, 4294967268))) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$t89 = $l4 + 24; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l2 + 24; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l4 + 16; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l2 + 16; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l4 + 8; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l2 + 8; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l4; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l2; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1213::f1213($l4);
$l7 = 0;
break 3;
} while (false);
$l4 = ($l9 + ((int)((($l8 & 7) !== 0)))) & 0xFFFFFFFF;
$t101 = $l1; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l9 = unpack('V', $__astroCompiler_M, $t101)[1];
$l2 = $l9;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t102 = ($l4 === 0);
if ($t102) { break 2; }
$t103 = $l2; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$l13 = unpack('P', $__astroCompiler_M, $t103)[1];
$t104 = $l2; $t105 = __add64(((__shru64(($l13 ^ -1), 7)) & 72340172838076673), ($l13 | 9187201950435737471)); if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t106 = ($l8 < 8);
if ($t106) { break 1; }
$t107 = $l9; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = (($l9 + $l8) & 0xFFFFFFFF); $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
break 2;
} while (false);
$t110 = ($l8 === 0);
if ($t110) { break 1; }
__copy($__astroCompiler_M, ($l9 + 8) & 0xFFFFFFFF, $l9, $l8);
} while (false);
$l8 = 0;
$l11 = $l7;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l9 + (__mul32($l8, 4294967268))) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t111 = ($l7 === $l2);
if ($t111) { break 2; }
$l4 = ($l4 + 4294967268) & 0xFFFFFFFF;
$l8 = ($l9 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l10;
$t112 = (($l8 + 1) & 0xFFFFFFFF); if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$t113 = ((ord($__astroCompiler_M[$t112])) !== 128);
if ($t113) { continue 1; }
break;
}
$l8 = ($l10 + 1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t114 = C1216::f1216($l5, $l1, $l10);
$l13 = $t114;
$l2 = $l11 & (($l13 & 0xFFFFFFFF));
$t115 = C1217::f1217($l1, $l13);
$l12 = $t115;
$t116 = ((((($l10 - $l2) & 0xFFFFFFFF) ^ (($l12 - $l2) & 0xFFFFFFFF)) & $l11) < 8);
if ($t116) { break 3; }
$t117 = (($l9 + $l12) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$l11 = ord($__astroCompiler_M[$t117]);
C1218::f1218($l1, $l12, $l13);
$l2 = ((($l9 + (__mul32($l12, 4294967268))) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
do {
$t118 = ($l11 === 255);
if ($t118) { break 1; }
C3381::f3381($l4, $l2, 7);
$t119 = $l1 + 4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l11 = unpack('V', $__astroCompiler_M, $t119)[1];
continue 2;
} while (false);
break;
}
$t120 = (($l9 + $l10) & 0xFFFFFFFF); $t121 = 255; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255);
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l11 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = (((($l9 + ($l11 & (($l10 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t124 = 255; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255);
$t125 = $l4 + 24; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l2 + 24; $t127 = unpack('V', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 16; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l2 + 16; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l4 + 8; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l2 + 8; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l4; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l2; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
continue 3;
} while (false);
$t137 = $l1 + 8; $t138 = (((($l11 < 8)) ? $l11 : (__mul32(((($l11 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - $l6) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 3;
} while (false);
C1218::f1218($l1, $l10, $l13);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 4294967295;
} while (false);
} while (false);
$t139 = $l0 + 4; $t140 = $l6; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0; $t142 = $l7; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
