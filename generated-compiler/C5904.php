<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5904 {
public static function f5904($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 76, $l1);
$t0 = $l0 + 104; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C5720::f5720(($l0 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1]);
$l3 = $t1;
$l4 = ($l0 + 248) & 0xFFFFFFFF;
$t2 = $l0 + 240; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 244; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5741::f5741($l4, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l3);
$t5 = $l0 + 244; $t6 = $t4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 240; $t8 = 1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l1 + 8) & 0xFFFFFFFF;
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, $l5);
$t9 = $l2 + 36; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = ((unpack('V', $__astroCompiler_M, $t9)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l2 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l3 === 0);
if ($t11) { break 2; }
do {
do {
do {
do {
$t12 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 3; } else { break 4; }
} while (false);
$t14 = (($l1 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l6 + 41; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = C6174::f6174(ord($__astroCompiler_M[$t15]));
$t17 = $t16;
if ($t17) { break 3; }
$t18 = $l6 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C6199::f6199(unpack('V', $__astroCompiler_M, $t18)[1]);
$t20 = $t19;
if ($t20) { break 3; }
$t21 = $l6 + 24; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l7 = ord($__astroCompiler_M[$t21]);
$l8 = ($l6 + 24) & 0xFFFFFFFF;
C6149::f6149(($l2 + 56) & 0xFFFFFFFF, $l8);
$t22 = $l2 + 56; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) === 4294967294);
if ($t23) { break 3; }
$t24 = $l2 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 48; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 56; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 40; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
do {
do {
do {
do {
do {
$t30 = $l0 + 240; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('V', $__astroCompiler_M, $t30)[1]) === 0);
if ($t31) { break 1; }
$t32 = $l0 + 244; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
C6306::f6306(($l2 + 8) & 0xFFFFFFFF, $l8);
$t33 = $l6 + 43; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l10 = ord($__astroCompiler_M[$t33]);
$l8 = 2;
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l11 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l12 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l6 + 41; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ord($__astroCompiler_M[$t36]);
if ($t37 === 0) { break 2; } elseif ($t37 === 1) { break 5; } elseif ($t37 === 2) { break 3; } elseif ($t37 === 3) { break 4; } else { break 2; }
} while (false);
C5387::f5387(($l2 + 40) & 0xFFFFFFFF);
break 7;
} while (false);
C11753::f11753(1148776, 40, 1149096);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 18;
break 2;
} while (false);
$l8 = 10;
} while (false);
$t38 = $l2 + 64; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 80; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 56; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l2 + 72; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l2 + 94; $t45 = $l8; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l2 + 93; $t47 = $l10; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l2 + 88; $t49 = $l11; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 84; $t51 = $l12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 92; $t53 = (int)((($l7 & 255) === 65)); if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
C5738::f5738($l4, $l9, ($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
$t54 = (($l1 + 4) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l6 + 24; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$l8 = ord($__astroCompiler_M[$t55]);
$l7 = ($l6 + 24) & 0xFFFFFFFF;
C6149::f6149(($l2 + 40) & 0xFFFFFFFF, $l7);
$t56 = $l2 + 40; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ((unpack('V', $__astroCompiler_M, $t56)[1]) === 4294967294);
if ($t57) { break 2; }
$t58 = $l2 + 48; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l2 + 64; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 40; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 56; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
do {
$t64 = $l0 + 240; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ((unpack('V', $__astroCompiler_M, $t64)[1]) === 0);
if ($t65) { break 1; }
$t66 = $l0 + 244; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l9 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l2 + 48; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 80; $t69 = unpack('V', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 40; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 72; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
C6306::f6306(($l2 + 16) & 0xFFFFFFFF, $l7);
$t73 = $l2 + 94; $t74 = 4; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
$t75 = $l2 + 92; $t76 = (int)((($l8 & 255) === 65)); if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$t77 = $l6 + 50; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 + 93; $t79 = ord($__astroCompiler_M[$t77]); if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l2 + 16; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l2 + 84; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
C5738::f5738($l4, $l9, ($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
C5387::f5387(($l2 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$t83 = (($l1 + 4) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l6 + 24; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l8 = ord($__astroCompiler_M[$t84]);
$l7 = ($l6 + 24) & 0xFFFFFFFF;
C6149::f6149(($l2 + 40) & 0xFFFFFFFF, $l7);
$t85 = $l2 + 40; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = ((unpack('V', $__astroCompiler_M, $t85)[1]) === 4294967294);
if ($t86) { break 1; }
$t87 = $l2 + 48; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l2 + 64; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 40; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l2 + 56; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
do {
$t93 = $l0 + 240; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = ((unpack('V', $__astroCompiler_M, $t93)[1]) === 0);
if ($t94) { break 1; }
$t95 = $l0 + 244; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l9 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l2 + 48; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l2 + 80; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l2 + 40; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l2 + 72; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
C6306::f6306(($l2 + 24) & 0xFFFFFFFF, $l7);
$t102 = $l2 + 94; $t103 = 1; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l2 + 92; $t105 = (int)((($l8 & 255) === 65)); if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
$t106 = $l6 + 50; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = $l2 + 93; $t108 = ord($__astroCompiler_M[$t106]); if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l2 + 24; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l2 + 84; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
C5738::f5738($l4, $l9, ($l2 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
C5387::f5387(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931($l2, $l5);
$t112 = $l2 + 4; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l6 = ((unpack('V', $__astroCompiler_M, $t112)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t113 = $l2; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l3 = unpack('V', $__astroCompiler_M, $t113)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t114 = ($l6 === 0);
if ($t114) { break 1; }
$t115 = $l3 + 4; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l1 = unpack('V', $__astroCompiler_M, $t115)[1];
do {
do {
do {
do {
do {
$t116 = $l3; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$t117 = ord($__astroCompiler_M[$t116]);
if ($t117 === 0) { break 1; } elseif ($t117 === 1) { break 2; } elseif ($t117 === 2) { break 3; } elseif ($t117 === 3) { break 4; } elseif ($t117 === 4) { break 5; } else { break 1; }
} while (false);
C5426::f5426($l0, 80, $l1);
C5427::f5427($l0, 16, ($l1 + 28) & 0xFFFFFFFF);
C5535::f5535($l0, ($l1 + 8) & 0xFFFFFFFF);
C5428::f5428($l0);
break 6;
} while (false);
C5426::f5426($l0, 77, $l1);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5553::f5553($l0, ($l1 + 24) & 0xFFFFFFFF);
$t118 = $l1 + 32; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l1 + 41; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
C5522::f5522($l0, unpack('V', $__astroCompiler_M, $t118)[1], ((__shru64(73184060880715844, ((((ord($__astroCompiler_M[$t119])) << (4 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF));
$t120 = $l0 + 322; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$t121 = ((ord($__astroCompiler_M[$t120])) !== 1);
if ($t121) { break 5; }
C5880::f5880($l1, $l0);
break 5;
} while (false);
C5426::f5426($l0, 78, $l1);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5553::f5553($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t122 = $l1 + 32; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l8 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l8 === 0);
if ($t123) { break 1; }
C5431::f5431($l0, $l8);
} while (false);
do {
$t124 = $l1 + 36; if ($t124 < 0 || $t124 + 1 > $__astroCompiler_N) __oob($t124);
$t125 = ((ord($__astroCompiler_M[$t124])) === 255);
if ($t125) { break 1; }
C5452::f5452($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
$t126 = $l0 + 322; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$t127 = ((ord($__astroCompiler_M[$t126])) !== 1);
if ($t127) { break 4; }
C5883::f5883($l1, $l0);
break 4;
} while (false);
C5426::f5426($l0, 81, $l1);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5553::f5553($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t128 = $l1 + 32; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l8 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = ($l8 === 0);
if ($t129) { break 1; }
C5431::f5431($l0, $l8);
} while (false);
$t130 = $l1 + 36; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$t131 = ((ord($__astroCompiler_M[$t130])) === 255);
if ($t131) { break 3; }
C5452::f5452($l0, ($l1 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C5557::f5557($l0, $l1);
break 3;
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C5445::f5445($l0);
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
