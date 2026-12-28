<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3068 {
public static function f3068($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l14 = 0;
$l3 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C3449::f3449(($l3 + 96) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$l4 = 0;
$t2 = $l3 + 100; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 96; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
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
$t4 = ((($l5 + 8) & 0xFFFFFFFF) === $l6);
if ($t4) { break 7; }
do {
$t5 = $l5; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l7 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
$t6 = ($l7 === 7);
if ($t6) { break 1; }
$t7 = ($l7 === 40);
if ($t7) { break 3; }
$t8 = ($l7 === 61);
if ($t8) { break 4; }
$t9 = ($l7 === 144);
if ($t9) { break 5; }
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t10 = C2765::f2765($l7);
$t11 = ($t10 === 0);
if ($t11) { continue 2; }
break 14;
} while (false);
break;
}
$t12 = (($l5 + 4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 64);
if ($t14) { break 5; }
break 9;
} while (false);
$t15 = (($l5 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l7 = ord($__astroCompiler_M[$t16]);
$t17 = $l7;
if ($t17) { break 3; }
$l7 = 12;
$l8 = 8;
break 7;
} while (false);
$t18 = (($l5 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 7; }
break 3;
} while (false);
$t21 = (($l5 + 4) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 24; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 64);
if ($t23) { break 2; }
$l4 = 28;
break 8;
} while (false);
$t24 = ($l7 === 49);
if ($t24) { break 3; }
} while (false);
$l4 = 0;
break 7;
} while (false);
C11753::f11753(1094512, 40, 1101768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 28;
$l8 = 24;
} while (false);
$t25 = $l4 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = (($l4 + $l7) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = (($l4 + $l8) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
continue 2;
} while (false);
break;
}
$l4 = 12;
} while (false);
$t28 = (($l5 + $l4) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l5 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l5 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
do {
do {
do {
do {
do {
do {
$t31 = $l0 + 37; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) !== 1);
if ($t32) { break 1; }
$t33 = $l2 + 172; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 176; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l11 = unpack('V', $__astroCompiler_M, $t34)[1];
C11574::f11574(($l3 + 88) & 0xFFFFFFFF, $l10, $l11);
$t35 = $l3 + 88; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l5 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l5 === 0);
if ($t36) { break 1; }
$t37 = $l3 + 92; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C3069::f3069(($l3 + 80) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t37)[1]);
$t38 = $l3 + 80; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l12 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l12 === 0);
if ($t39) { break 1; }
do {
$t40 = $l0 + 92; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l5 === 0);
if ($t41) { break 1; }
$t42 = $l0 + 96; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l7 = unpack('V', $__astroCompiler_M, $t42)[1];
break 6;
} while (false);
$t43 = $l3 + 84; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l0 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t44)[1]), 12);
$t45 = $l0 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l7 = unpack('V', $__astroCompiler_M, $t45)[1];
$l6 = ($l7 + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t46 = ($l5 === 0);
if ($t46) { break 5; }
do {
do {
$t47 = $l7 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('V', $__astroCompiler_M, $t47)[1]) !== $l8);
if ($t48) { break 1; }
$t49 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = C11702::f11702(unpack('V', $__astroCompiler_M, $t49)[1], $l12, $l8);
$t51 = ($t50 === 0);
if ($t51) { break 2; }
} while (false);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l6 = ($l6 + 12) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11572::f11572(($l3 + 72) & 0xFFFFFFFF, $l10, $l11);
$l5 = 0;
$t52 = $l3 + 72; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l7 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l7 === 0);
if ($t53) { break 2; }
$t54 = $l3 + 76; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C11573::f11573(($l3 + 64) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t54)[1]);
$t55 = $l3 + 64; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l7 === 0);
if ($t56) { break 2; }
$t57 = $l3 + 68; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C3069::f3069(($l3 + 56) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t57)[1]);
$t58 = $l3 + 60; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l7 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3 + 56; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l5 = unpack('V', $__astroCompiler_M, $t59)[1];
break 3;
} while (false);
$l7 = ($l4) ? $l9 : 0;
$l5 = ($l4) ? $l4 : 1;
break 5;
} while (false);
} while (false);
$l8 = ($l5) ? $l7 : $l8;
$l12 = ($l5) ? $l5 : $l12;
} while (false);
$t60 = $l2 + 352; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C2474::f2474(($l3 + 48) & 0xFFFFFFFF, $l12, $l8, unpack('V', $__astroCompiler_M, $t60)[1]);
$t61 = $l3 + 48; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l5 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l3 + 52; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l7 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l0 + 96; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 92; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$t67 = $l3 + 108; $t68 = $l7; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 104; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = ($l4 === 0);
if ($t71) { break 1; }
$t72 = $l3 + 172; $t73 = $l9; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 168; $t75 = $l4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
do {
$t76 = C2630::f2630(($l3 + 104) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$l5 = $l4;
$l7 = $l9;
break 2;
} while (false);
$t78 = $l2 + 352; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l6 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 148; $t80 = $l9; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 144; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 140; $t84 = 2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 136; $t86 = 1101744; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 132; $t88 = $l7; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l3 + 128; $t90 = $l5; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
C1149::f1149(($l3 + 40) & 0xFFFFFFFF, $l6, ($l3 + 128) & 0xFFFFFFFF);
$t91 = $l3 + 44; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l7 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l3 + 40; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l5 = unpack('V', $__astroCompiler_M, $t92)[1];
} while (false);
$t93 = C3070::f3070(1096000, $l5, $l7, $l2);
C2734::f2734($l1, 0, $t93);
} while (false);
do {
$t94 = $l0 + 38; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$t95 = ((ord($__astroCompiler_M[$t94])) === 0);
if ($t95) { break 1; }
$l4 = ($l0 + 44) & 0xFFFFFFFF;
C638::f638(($l3 + 32) & 0xFFFFFFFF, $l4);
do {
do {
do {
$t96 = $l3 + 32; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l5 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = ($l5 === 0);
if ($t97) { break 1; }
$t98 = $l3 + 36; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l4 = unpack('V', $__astroCompiler_M, $t98)[1];
break 2;
} while (false);
do {
do {
$t99 = $l0 + 24; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ((unpack('V', $__astroCompiler_M, $t99)[1]) === 4294967295);
if ($t100) { break 1; }
$t101 = $l0 + 32; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l5 = unpack('V', $__astroCompiler_M, $t101)[1];
C2743::f2743(($l3 + 168) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
$t102 = $l3 + 140; $t103 = 2; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 136; $t105 = 1101744; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 132; $t107 = $l5; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0 + 28; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l3 + 128; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
C2575::f2575(($l3 + 128) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
$t111 = $l3 + 168; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l3 + 104; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 176; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l3 + 112; $t116 = unpack('V', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
break 2;
} while (false);
C2743::f2743(($l3 + 104) & 0xFFFFFFFF, 10);
} while (false);
$t117 = $l3 + 188; $t118 = 0; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
do {
do {
$t119 = $l2 + 172; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l2 + 176; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = C11566::f11566(unpack('V', $__astroCompiler_M, $t119)[1], unpack('V', $__astroCompiler_M, $t120)[1]);
$t122 = $t121;
if ($t122) { break 1; }
$t123 = $l2 + 96; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = $l2 + 100; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
C2614::f2614(($l3 + 188) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t123)[1], unpack('V', $__astroCompiler_M, $t124)[1]);
break 2;
} while (false);
C2491::f2491(($l2 + 168) & 0xFFFFFFFF, ($l3 + 188) & 0xFFFFFFFF);
} while (false);
$t125 = $l3 + 188; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l5 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l3 + 168; $t127 = 0; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$l5 = $l5 ^ (__rotl32($l5, 15));
$l13 = $l5;
$l13 = (($l5 < 2176782336)) ? $l13 : (__add64($l13, -2176782336));
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t128 = ($l13 === 0);
if ($t128) { break 2; }
$l14 = __divu64($l13, 36);
$t129 = (((__sub64($l13, (__mul64($l14, 36)))) & 0xFFFFFFFF)) + 1110476; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$t130 = (((($l3 + 168) & 0xFFFFFFFF) + ($l5 & 255)) & 0xFFFFFFFF); $t131 = ord($__astroCompiler_M[$t129]); if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
$t132 = $l3 + 175; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$l5 = ((ord($__astroCompiler_M[$t132])) + 1) & 0xFFFFFFFF;
$t133 = $l3 + 175; $t134 = $l5; if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255);
$l13 = $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l3 + 168; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$l13 = unpack('P', $__astroCompiler_M, $t135)[1];
$t136 = $l3 + 120; $t137 = $l13; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l3 + 148; $t139 = 1; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l3 + 144; $t141 = 1101749; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 132; $t143 = 3; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l3 + 128; $t145 = 1101746; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l3 + 140; $t147 = __shru64($l13, 56); if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 136; $t149 = ($l3 + 120) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
C2576::f2576(($l3 + 128) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t150 = $l3 + 112; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l3 + 136; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 104; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l3 + 128; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
C1510::f1510($l4);
$t156 = $l3 + 136; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$t157 = $l4 + 8; $t158 = unpack('V', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l3 + 128; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l4; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
C638::f638(($l3 + 24) & 0xFFFFFFFF, $l4);
$t162 = $l3 + 24; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l5 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = ($l5 === 0);
if ($t163) { break 2; }
$t164 = $l3 + 28; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l4 = unpack('V', $__astroCompiler_M, $t164)[1];
} while (false);
$t165 = $l0 + 88; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
C1165::f1165(($l3 + 16) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t165)[1]);
$t166 = $l3 + 16; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$l13 = unpack('P', $__astroCompiler_M, $t166)[1];
$t167 = $l0 + 88; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 88; $t169 = ((unpack('V', $__astroCompiler_M, $t167)[1]) + 1) & 0xFFFFFFFF; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l2 + 352; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l0 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = $l3 + 176; $t172 = $l13; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l3 + 172; $t174 = $l4; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l3 + 168; $t176 = $l5; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
C1148::f1148(($l3 + 8) & 0xFFFFFFFF, $l0, ($l3 + 168) & 0xFFFFFFFF);
$t177 = $l3 + 8; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l3 + 12; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = C3070::f3070(1096724, unpack('V', $__astroCompiler_M, $t177)[1], unpack('V', $__astroCompiler_M, $t178)[1], $l2);
C2734::f2734($l1, 0, $t179);
break 2;
} while (false);
C11809::f11809(1101752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
