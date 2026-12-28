<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3400 {
public static function f3400($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 28; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 32; $t4 = ($l5 + 28) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = $l8 >> (3 & 31);
$l9 = (($l7 < 8)) ? $l7 : (__mul32($l2, 7));
$t7 = ($l3 <= ($l9 >> (1 & 31)));
if ($t7) { break 1; }
do {
do {
$l2 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (($l3 > $l2)) ? $l3 : $l2;
$t8 = ($l3 < 15);
if ($t8) { break 1; }
$t9 = ($l3 > 536870911);
if ($t9) { break 4; }
$l3 = (1 << (((32 - (__clz32((((__divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
C6896::f6896(($l5 + 64) & 0xFFFFFFFF, $l2, 16, 8, $l3, $l4);
$t10 = $l5 + 72; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 68; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l11 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l5 + 64; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l4 === 0);
if ($t13) { break 5; }
$t14 = $l5 + 76; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
do {
$l7 = ($l11 + 9) & 0xFFFFFFFF;
$t15 = ($l7 === 0);
if ($t15) { break 1; }
__fill($__astroCompiler_M, $l4, 255, $l7);
} while (false);
$t16 = $l5 + 60; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 56; $t19 = $l10; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 52; $t21 = $l11; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 48; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 40; $t25 = 34359738384; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l5 + 36; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l16 = ((unpack('P', $__astroCompiler_M, $t29)[1]) ^ -1) & -9187201950435737472;
$l12 = ($l5 + 48) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l6 === 0);
if ($t30) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t31 = ($l16 !== 0);
if ($t31) { break 2; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t32 = $l2; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$l16 = ((unpack('P', $__astroCompiler_M, $t32)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF;
$t33 = C3401::f3401(($l5 + 32) & 0xFFFFFFFF, $l1, $l13);
$l17 = $t33;
$t34 = C3402::f3402($l12, $l17);
$l7 = $t34;
$l8 = ((__shru64($l17, 25)) & 0xFFFFFFFF);
$t35 = (($l4 + $l7) & 0xFFFFFFFF); $t36 = $l8; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = (((($l4 + ($l11 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t38 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$l7 = ((($l4 - (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l13 = ((((unpack('V', $__astroCompiler_M, $t39)[1]) - (($l13 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t40 = $l13 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l7 + 8; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l13; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l7; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l16 = (__add64($l16, -1)) & $l16;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l1 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 60; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 56; $t50 = ($l10 - $l3) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C3381::f3381($l1, $l12, 4);
$t51 = $l5 + 52; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l3 === 0);
if ($t52) { break 4; }
$t53 = $l5 + 40; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l5 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C156::f156(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1], ($l3 + 1) & 0xFFFFFFFF);
$t55 = $l5 + 48; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l5 + 72; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l5 + 64; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l5 + 68; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C157::f157(((unpack('V', $__astroCompiler_M, $t55)[1]) - (unpack('V', $__astroCompiler_M, $t56)[1])) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t57)[1], unpack('V', $__astroCompiler_M, $t58)[1]);
break 4;
} while (false);
$l2 = ($l2 + ((int)((($l8 & 7) !== 0)))) & 0xFFFFFFFF;
$t59 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
$l3 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t60 = $l2;
if ($t60) { break 1; }
do {
do {
$t61 = ($l8 < 8);
if ($t61) { break 1; }
$t62 = $l4; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = (($l4 + $l8) & 0xFFFFFFFF); $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
break 2;
} while (false);
$t65 = ($l8 === 0);
if ($t65) { break 1; }
__copy($__astroCompiler_M, ($l4 + 8) & 0xFFFFFFFF, $l4, $l8);
} while (false);
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l3 = $l2;
$t66 = ($l3 === $l8);
if ($t66) { break 1; }
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$l13 = ($l4 + $l3) & 0xFFFFFFFF;
$t67 = $l13; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) !== 128);
if ($t68) { continue 3; }
$l10 = ($l4 + ((($l3 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t69 = C3401::f3401(($l5 + 32) & 0xFFFFFFFF, $l1, $l3);
$l16 = $t69;
$l11 = $l7 & (($l16 & 0xFFFFFFFF));
$t70 = C3402::f3402($l1, $l16);
$l12 = $t70;
$t71 = ((((($l3 - $l11) & 0xFFFFFFFF) ^ (($l12 - $l11) & 0xFFFFFFFF)) & $l7) < 8);
if ($t71) { break 3; }
$l11 = ($l4 + $l12) & 0xFFFFFFFF;
$t72 = $l11; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l14 = ord($__astroCompiler_M[$t72]);
$l15 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t73 = $l11; $t74 = $l15; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
$t75 = (((($l4 + ((($l12 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t76 = $l15; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$l11 = ((($l4 - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
do {
$t77 = ($l14 !== 255);
if ($t77) { break 1; }
$t78 = $l13; $t79 = 255; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = (((($l4 + ((($l3 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t81 = 255; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$t82 = $l10 + 8; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l11 + 8; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l10; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l11; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
continue 5;
} while (false);
C3381::f3381($l10, $l11, 4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t88 = $l1 + 8; $t89 = ($l9 - $l6) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
break 7;
} while (false);
$l11 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t90 = $l13; $t91 = $l11; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$t92 = (((($l4 + ((($l3 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t93 = $l11; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t94 = $l3; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$l16 = unpack('P', $__astroCompiler_M, $t94)[1];
$t95 = $l3; $t96 = __add64(((__shru64(($l16 ^ -1), 7)) & 72340172838076673), ($l16 | 9187201950435737471)); if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11640::f11640(($l5 + 16) & 0xFFFFFFFF, $l4);
$t97 = $l5 + 20; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l10 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = $l5 + 16; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l11 = unpack('V', $__astroCompiler_M, $t98)[1];
break 3;
} while (false);
C11640::f11640(($l5 + 8) & 0xFFFFFFFF, $l4);
$t99 = $l5 + 12; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l10 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l5 + 8; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l11 = unpack('V', $__astroCompiler_M, $t100)[1];
break 2;
} while (false);
$l11 = 4294967295;
} while (false);
$t101 = $l0 + 4; $t102 = $l10; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l0; $t104 = $l11; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
