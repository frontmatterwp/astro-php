<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11481 {
public static function f11481($l0, $l1) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11483::f11483(($l2 + 56) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 60; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 >= $l6);
if ($t4) { break 1; }
$t5 = C11454::f11454($l1);
$t6 = (($t5 & 255) !== 40);
if ($t6) { break 1; }
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 20; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l8 = $l4;
$l9 = $l3;
do {
$t9 = ($l3 !== 4294967295);
if ($t9) { break 1; }
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
} while (false);
do {
$t12 = C11432::f11432($l8, $l9, 1232109, 3);
$t13 = $t12;
if ($t13) { break 1; }
$l8 = $l4;
$l9 = $l3;
do {
$t14 = ($l3 !== 4294967295);
if ($t14) { break 1; }
$t15 = $l4 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
} while (false);
C11450::f11450($l1, $l8, $l9);
$t17 = $l0 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 3;
} while (false);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
C1123::f1123(($l2 + 48) & 0xFFFFFFFF, $l10, $l6, $l7, 1232208);
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('V', $__astroCompiler_M, $t24)[1];
$l12 = ($l11 + 1) & 0xFFFFFFFF;
$t25 = $l2 + 52; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l13 = unpack('V', $__astroCompiler_M, $t25)[1];
$l14 = ($l11 + $l13) & 0xFFFFFFFF;
$l15 = 0;
$l16 = 0;
$l17 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l18 = $l16;
$l19 = $l15;
$l20 = ($l12 + $l19) & 0xFFFFFFFF;
$l8 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = ($l11 + $l8) & 0xFFFFFFFF;
$t26 = ($l9 === $l14);
if ($t26) { break 2; }
$l16 = ($l19 + $l8) & 0xFFFFFFFF;
$l15 = ($l16 + 1) & 0xFFFFFFFF;
do {
do {
do {
$t27 = $l9; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (ord($__astroCompiler_M[$t27])) + 1226072; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ord($__astroCompiler_M[$t28]);
if ($t29 === 0) { break 2; } elseif ($t29 === 1) { break 7; } elseif ($t29 === 2) { break 1; } elseif ($t29 === 3) { break 12; } elseif ($t29 === 4) { break 3; } elseif ($t29 === 5) { break 6; } else { break 2; }
} while (false);
$t30 = ($l15 >= $l13);
if ($t30) { break 6; }
$t31 = (($l20 + $l8) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) !== 10);
if ($t32) { break 6; }
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = ((((($l5 + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
} while (false);
$t33 = $l1 + 20; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
do {
$t35 = ($l17 === 0);
if ($t35) { break 1; }
$t36 = $l1 + 24; $t37 = ((($l5 + $l18) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l1 + 28; $t40 = ((unpack('V', $__astroCompiler_M, $t38)[1]) + $l17) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
$t41 = $l2 + 100; $t42 = 0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 92; $t44 = 4294967303; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l2 + 72; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 68; $t48 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 64; $t50 = 24; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 6;
} while (false);
$l14 = ((($l5 + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF;
$l20 = ($l14 + 1) & 0xFFFFFFFF;
$t51 = $l1 + 20; $t52 = $l20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l17;
if ($t53) { break 2; }
$t54 = $l1 + 24; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l16 = unpack('V', $__astroCompiler_M, $t54)[1];
break 4;
} while (false);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l11 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l16 = ((($l5 + $l18) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$t55 = $l1 + 24; $t56 = $l16; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 28; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l1 + 28; $t59 = ((unpack('V', $__astroCompiler_M, $t57)[1]) + $l17) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$l9 = 0;
do {
do {
do {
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
$l15 = ($l14 + $l9) & 0xFFFFFFFF;
$t60 = ((($l15 + 1) & 0xFFFFFFFF) >= $l6);
if ($t60) { break 1; }
$l11 = 1;
$t61 = C11454::f11454($l1);
$t62 = ($t61 & 255) + 1227352; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ord($__astroCompiler_M[$t62]);
if ($t63 === 0) { break 2; } elseif ($t63 === 1) { break 3; } elseif ($t63 === 2) { break 4; } elseif ($t63 === 3) { break 5; } elseif ($t63 === 4) { break 7; } elseif ($t63 === 5) { break 6; } elseif ($t63 === 6) { break 8; } else { break 2; }
} while (false);
C11439::f11439(($l2 + 40) & 0xFFFFFFFF, ((((($l10 + $l7) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF, $l9);
$t64 = $l2 + 92; $t65 = 7; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 40; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l2 + 96; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
break 11;
} while (false);
C11439::f11439(($l2 + 8) & 0xFFFFFFFF, ((((($l10 + $l7) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF, $l9);
$t69 = $l2 + 8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 12; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C11488::f11488(($l2 + 92) & 0xFFFFFFFF, $l1, $l20, unpack('V', $__astroCompiler_M, $t69)[1], unpack('V', $__astroCompiler_M, $t70)[1]);
break 10;
} while (false);
$t71 = $l1 + 20; $t72 = ($l15 + 2) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C11439::f11439(($l2 + 16) & 0xFFFFFFFF, ((((($l10 + $l7) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF, $l9);
$t73 = $l2 + 92; $t74 = 7; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 96; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
break 9;
} while (false);
$t78 = $l1 + 20; $t79 = ($l15 + 2) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
C11489::f11489(($l2 + 92) & 0xFFFFFFFF, $l1, $l20);
break 8;
} while (false);
C11484::f11484(($l2 + 116) & 0xFFFFFFFF, ((((($l10 + $l7) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF, $l9);
$l8 = ($l15 + 1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t80 = $l1 + 24; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l15 = unpack('V', $__astroCompiler_M, $t80)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t81 = ($l8 >= $l6);
if ($t81) { break 2; }
do {
do {
do {
do {
do {
do {
do {
$t82 = C11454::f11454($l1);
$l9 = $t82;
$t83 = ($l9 & 255) + 1227608; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$t84 = ord($__astroCompiler_M[$t83]);
if ($t84 === 0) { break 1; } elseif ($t84 === 1) { break 7; } elseif ($t84 === 2) { break 16; } elseif ($t84 === 3) { break 10; } elseif ($t84 === 4) { break 2; } elseif ($t84 === 5) { break 3; } elseif ($t84 === 6) { break 4; } elseif ($t84 === 7) { break 5; } else { break 1; }
} while (false);
$t85 = $l2 + 124; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l2 + 72; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 116; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l2 + 64; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
C11485::f11485(($l2 + 24) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
$t91 = $l2 + 24; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
C11488::f11488(($l2 + 92) & 0xFFFFFFFF, $l1, $l20, unpack('V', $__astroCompiler_M, $t91)[1], 4294967295);
break 17;
} while (false);
$t92 = $l1 + 20; $t93 = ($l8 + 1) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
C11431::f11431(($l2 + 116) & 0xFFFFFFFF, 1232106, 1232109);
break 4;
} while (false);
$t94 = $l1 + 20; $t95 = ($l8 + 1) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$t96 = $l1 + 24; $t97 = $l15; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
C3077::f3077(($l2 + 116) & 0xFFFFFFFF, $l9);
break 3;
} while (false);
$t98 = $l1 + 20; $t99 = ($l8 + 1) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t100 = $l1 + 24; $t101 = $l15; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
C3077::f3077(($l2 + 116) & 0xFFFFFFFF, $l9);
break 2;
} while (false);
$t102 = $l1 + 20; $t103 = ($l8 + 1) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
C3077::f3077(($l2 + 116) & 0xFFFFFFFF, $l9);
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t104 = $l1 + 20; $t105 = ($l8 + 1) & 0xFFFFFFFF; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
} while (false);
$t106 = $l2 + 124; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = $l2 + 72; $t108 = unpack('V', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l2 + 116; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l2 + 64; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
C11485::f11485(($l2 + 32) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
$t112 = $l2 + 100; $t113 = 4294967295; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 92; $t115 = 7; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 32; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l2 + 96; $t118 = unpack('V', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
break 9;
} while (false);
$t119 = $l1 + 20; $t120 = ($l8 + 1) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = C11451::f11451($l1, 0);
$t122 = $t121;
if ($t122) { break 7; }
C11486::f11486($l1, ($l2 + 116) & 0xFFFFFFFF);
$t123 = $l1 + 16; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l6 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l1 + 20; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l8 = unpack('V', $__astroCompiler_M, $t124)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 4294967295;
} while (false);
$l16 = ($l11 + $l16) & 0xFFFFFFFF;
$t125 = $l1 + 24; $t126 = $l16; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
} while (false);
$t127 = $l1 + 20; $t128 = ($l15 + 2) & 0xFFFFFFFF; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = $l1 + 20; $t130 = ($l8 + 1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
} while (false);
C11489::f11489(($l2 + 92) & 0xFFFFFFFF, $l1, $l20);
C11442::f11442(($l2 + 116) & 0xFFFFFFFF);
} while (false);
$t131 = $l2 + 92; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l8 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l2 + 72; $t133 = $l3; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l2 + 68; $t135 = $l4; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 64; $t137 = 24; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = ($l8 === 4294967295);
if ($t138) { break 3; }
} while (false);
$t139 = $l2 + 108; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 16; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l2 + 100; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 8; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l2 + 92; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
C11425::f11425(($l2 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t148 = $l2 + 92; $t149 = 4294967295; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l2 + 72; $t151 = $l3; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l2 + 68; $t153 = $l4; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l2 + 64; $t155 = 24; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
} while (false);
$t156 = $l2 + 80; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 16; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l2 + 72; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 8; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l2 + 64; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
C11424::f11424(($l2 + 92) & 0xFFFFFFFF);
break 2;
} while (false);
$t165 = $l0 + 8; $t166 = $l3; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0 + 4; $t168 = $l4; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l0; $t170 = 2; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
