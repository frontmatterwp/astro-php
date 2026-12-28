<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11639 {
public static function f11639($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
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
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$l2 = 2;
$t2 = $l1 + 14; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 14; }
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = $l1 + 12; $t6 = $l3 ^ 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l1 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l6 === 0);
if ($t10) { break 4; }
$t11 = ($l6 < $l4);
if ($t11) { break 3; }
$t12 = ($l6 === $l4);
if ($t12) { break 4; }
break 15;
} while (false);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 52; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l3 < $l6);
if ($t15) { break 4; }
break 12;
} while (false);
$t16 = $l1 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 52; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l8 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l7 === $l8);
if ($t18) { break 11; }
$t19 = $l1 + 60; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l3 = unpack('V', $__astroCompiler_M, $t19)[1];
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l7 + $l9) & 0xFFFFFFFF;
$t20 = ($l6 < $l8);
if ($t20) { break 4; }
break 8;
} while (false);
$t21 = (($l5 + $l6) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = (__s32((__s8_32(ord($__astroCompiler_M[$t21])))) < __s32(4294967232));
if ($t22) { break 12; }
} while (false);
do {
do {
$t23 = ($l6 === $l4);
if ($t23) { break 1; }
do {
do {
$l4 = ($l5 + $l6) & 0xFFFFFFFF;
$t24 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l2 = __s8_32(ord($__astroCompiler_M[$t24]));
$t25 = (__s32($l2) <= __s32(4294967295));
if ($t25) { break 1; }
$l2 = $l2 & 255;
break 2;
} while (false);
$t26 = $l4 + 1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l5 = (ord($__astroCompiler_M[$t26])) & 63;
$l10 = $l2 & 31;
do {
$t27 = ($l2 > 4294967263);
if ($t27) { break 1; }
$l2 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t28 = $l4 + 2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t28])) & 63);
do {
$t29 = ($l2 >= 4294967280);
if ($t29) { break 1; }
$l2 = $l5 | (($l10 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t30 = $l4 + 3; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l2 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t30])) & 63)) | ((($l10 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l4 = 1;
$t31 = (($l3 & 1) === 0);
if ($t31) { break 2; }
break 7;
} while (false);
$t32 = $l3 & 1;
if ($t32) { break 6; }
$t33 = $l1 + 14; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
break 11;
} while (false);
do {
$t35 = ($l2 < 128);
if ($t35) { break 1; }
$l4 = 2;
$t36 = ($l2 < 2048);
if ($t36) { break 1; }
$l4 = (($l2 < 65536)) ? 3 : 4;
} while (false);
$t37 = $l0 + 4; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l2 = ($l4 + $l6) & 0xFFFFFFFF;
$t39 = $l0 + 8; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 4; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 8;
} while (false);
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$t43 = $l1 + 48; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = (($l4 + $l3) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 12; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t44])) === (ord($__astroCompiler_M[$t45])));
if ($t46) { break 2; }
$t47 = ($l2 >= $l6);
if ($t47) { break 3; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t48 = (($l4 + $l2) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = (__s32((__s8_32(ord($__astroCompiler_M[$t48])))) <= __s32(4294967231));
if ($t49) { break 1; }
$l6 = $l2;
break 5;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t50 = ($l6 !== $l2);
if ($t50) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l1 + 56; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l1 + 48; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l11 = unpack('V', $__astroCompiler_M, $t52)[1];
$l10 = ($l11 + $l7) & 0xFFFFFFFF;
$l12 = ($l7 + $l3) & 0xFFFFFFFF;
$t53 = $l1 + 16; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l13 = unpack('V', $__astroCompiler_M, $t53)[1];
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l15 = (1 - $l13) & 0xFFFFFFFF;
$t54 = $l1 + 24; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l2 = unpack('V', $__astroCompiler_M, $t54)[1];
$l16 = ($l2 + $l7) & 0xFFFFFFFF;
$l17 = ($l3 - $l2) & 0xFFFFFFFF;
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$l21 = unpack('P', $__astroCompiler_M, $t55)[1];
$t56 = $l1 + 36; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l18 = unpack('V', $__astroCompiler_M, $t56)[1];
$l19 = $l18;
$l2 = $l7;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t57 = ($l7 !== $l2);
if ($t57) { break 1; }
do {
$t58 = (($l11 + $l6) & 0xFFFFFFFF); if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$t59 = (((__shru64($l21, (ord($__astroCompiler_M[$t58])))) & 0xFFFFFFFF)) & 1;
if ($t59) { break 1; }
$t60 = $l1 + 28; $t61 = $l12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l2 = $l12;
$t62 = ($l18 === 4294967295);
if ($t62) { break 4; }
$l6 = 0;
$l2 = $l12;
break 3;
} while (false);
do {
do {
$l20 = (int)(($l18 === 4294967295));
$l2 = ($l20) ? $l13 : ((($l13 > $l19)) ? $l13 : $l19);
$t63 = ($l2 >= $l3);
if ($t63) { break 1; }
$l4 = (((($l2 > $l3)) ? $l2 : $l3) - $l2) & 0xFFFFFFFF;
$l6 = ($l5 + $l2) & 0xFFFFFFFF;
$l2 = ($l7 + $l2) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t64 = $l6; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = (($l11 + $l2) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = ((ord($__astroCompiler_M[$t64])) !== (ord($__astroCompiler_M[$t65])));
if ($t66) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t67 = $l4;
if ($t67) { continue 1; }
break;
}
} while (false);
$l2 = $l14;
do {
do {
do {
$l4 = ($l20) ? 0 : $l19;
$t68 = ($l4 >= $l13);
if ($t68) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t69 = ($l2 >= $l3);
if ($t69) { break 3; }
$t70 = (($l5 + $l2) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = (($l10 + $l2) & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = ((ord($__astroCompiler_M[$t70])) !== (ord($__astroCompiler_M[$t71])));
if ($t72) { break 4; }
$l6 = (int)(($l4 < $l2));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t73 = $l6;
if ($t73) { continue 1; }
break;
}
} while (false);
$t74 = $l1 + 28; $t75 = $l12; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
do {
$t76 = ($l18 === 4294967295);
if ($t76) { break 1; }
$t77 = $l1 + 36; $t78 = 0; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$t79 = $l0 + 8; $t80 = $l12; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 4; $t82 = $l7; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l2 = 0;
break 15;
} while (false);
C11779::f11779($l2, $l3, 1239292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = $l1 + 28; $t84 = $l16; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l6 = $l17;
$l2 = $l16;
$t85 = ($l20 === 0);
if ($t85) { break 3; }
break 4;
} while (false);
$l2 = ($l15 + $l2) & 0xFFFFFFFF;
$t86 = $l20;
if ($t86) { break 3; }
$l6 = 0;
break 2;
} while (false);
$t87 = ($l2 >= $l8);
if ($t87) { break 8; }
$l6 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t88 = (($l11 + $l6) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$t89 = (__s32((__s8_32(ord($__astroCompiler_M[$t88])))) <= __s32(4294967231));
if ($t89) { break 1; }
$l8 = $l6;
break 10;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t90 = ($l8 === $l6);
if ($t90) { break 9; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t91 = $l1 + 36; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l19 = $l6;
} while (false);
$l6 = ($l2 + $l9) & 0xFFFFFFFF;
$t93 = ($l6 >= $l8);
if ($t93) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t94 = $l0 + 8; $t95 = $l2; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 4; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 4; $t99 = $l2; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$l2 = 0;
break 7;
} while (false);
$t100 = $l0 + 8; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0 + 4; $t103 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 4; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 4;
} while (false);
$t106 = $l0 + 8; $t107 = $l6; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0 + 4; $t109 = $l6; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l2 = 0;
break 5;
} while (false);
$l2 = $l8;
} while (false);
$t110 = $l0 + 8; $t111 = $l8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 4; $t113 = $l7; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 28; $t115 = (($l8 > $l2)) ? $l8 : $l2; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
} while (false);
$l2 = 1;
break 2;
} while (false);
$l2 = 2;
} while (false);
$t116 = $l0; $t117 = $l2; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
return;
} while (false);
C11805::f11805($l5, $l4, $l6, $l4, 1239308);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
