<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5627 {
public static function f5627($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 16; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 24; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = ((unpack('V', $__astroCompiler_M, $t7)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('V', $__astroCompiler_M, $t12)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l4 === 0);
if ($t13) { break 2; }
$t14 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l11 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 40; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 32; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t22 = C5666::f5666($l6, $l11, $l8, $l7, ($l2 + 32) & 0xFFFFFFFF, $l10);
$l12 = $t22;
$t23 = ($l12 === 0);
if ($t23) { continue 1; }
break;
}
$t24 = $l1 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (unpack('V', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C5667::f5667($l6, $l12, unpack('V', $__astroCompiler_M, $t25)[1], $l8, $l7);
$t26 = $l1 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l9; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l10 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 40; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 16; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 32; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$l4 = ($l6 + 120) & 0xFFFFFFFF;
$t34 = C5668::f5668($l4, $l10, ($l2 + 32) & 0xFFFFFFFF);
$t35 = $t34;
if ($t35) { break 2; }
C5669::f5669($l4, $l11, ($l2 + 16) & 0xFFFFFFFF);
$t36 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l11 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 24; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 40; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 16; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 32; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C5670::f5670($l4, $l11, ($l2 + 32) & 0xFFFFFFFF, $l12);
$t43 = $l9; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C5671::f5671($l4, $l12, unpack('V', $__astroCompiler_M, $t43)[1]);
break 2;
} while (false);
$t44 = $l1 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l1 + 16; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l9 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 40; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 16; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 32; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = C5672::f5672($l6, $l8, $l7, ($l2 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1]);
$l12 = $t55;
} while (false);
$t56 = $l0 + 24; $t57 = $l12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l5 = ($l6 + 32) & 0xFFFFFFFF;
$t58 = $l3 + 8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l9 = ((unpack('V', $__astroCompiler_M, $t58)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l8 = ((($l2 + 32) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t59 = $l3 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l11 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t60 = ($l9 === 0);
if ($t60) { break 2; }
$t61 = $l11; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C5673::f5673(($l2 + 32) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t61)[1]);
do {
do {
$t62 = $l2 + 44; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l4 === 0);
if ($t63) { break 1; }
$t64 = $l2 + 32; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$l13 = unpack('P', $__astroCompiler_M, $t64)[1];
$t65 = $l2 + 40; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l10 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = 0 + 1148440; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l8; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = 0 + 1148448; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l8 + 8; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l2 + 32; $t73 = $l10; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = C5674::f5674($l4, $l13, ($l2 + 32) & 0xFFFFFFFF);
$l10 = $t74;
break 2;
} while (false);
$t75 = $l2 + 32; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l10 = unpack('V', $__astroCompiler_M, $t75)[1];
} while (false);
$t76 = $l2 + 16; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 32; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 24; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l4 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l2 + 40; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 36; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l7 = $l4 ^ (__rotl32((unpack('V', $__astroCompiler_M, $t82)[1]), 16));
$l13 = ($l4 << (32 & 63)) | $l7;
$l4 = ($l10 + 4294967280) & 0xFFFFFFFF;
$t83 = (($l10 + 4294967288) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l2 + 52; $t85 = ($l2 + 32) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
do {
$t86 = $l6;
if ($t86) { break 1; }
C5327::f5327(($l2 + 8) & 0xFFFFFFFF, $l4, 1, $l10, 1);
} while (false);
$t87 = $l2 + 60; $t88 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 56; $t90 = ($l2 + 52) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
C5675::f5675($l2, $l4, $l13, ($l2 + 56) & 0xFFFFFFFF, 1148120);
$t91 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l6 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l2 + 4; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l10 = unpack('V', $__astroCompiler_M, $t92)[1];
do {
do {
$t93 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = ((unpack('V', $__astroCompiler_M, $t93)[1]) !== 1);
if ($t94) { break 1; }
$t95 = (($l6 + $l10) & 0xFFFFFFFF); if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
C3957::f3957($l4, $l10, ord($__astroCompiler_M[$t95]), $l7 >> (25 & 31));
$t96 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l4 = ((unpack('V', $__astroCompiler_M, $t96)[1]) - (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ($l4 + 4294967280) & 0xFFFFFFFF;
$t97 = $l2 + 32; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l10; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l2 + 40; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l10 + 8; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
break 2;
} while (false);
$l4 = ($l6 - (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t103 = (($l4 + 4294967292) & 0xFFFFFFFF); $t104 = $l12; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
