<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10000 {
public static function f10000($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l6 | $l2;
$t4 = $l5 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 13; $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C10001::f10001(($l5 + 76) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$l6 = ($l5 + 84) & 0xFFFFFFFF;
$t11 = $l5 + 80; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
do {
do {
do {
do {
$t12 = $l5 + 76; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l8 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l8 === 4294967294);
if ($t13) { break 1; }
$t14 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 16; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l5 + 24; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l5 + 108; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 104; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l10 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 100; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l11 = unpack('V', $__astroCompiler_M, $t22)[1];
break 2;
} while (false);
$t23 = $l5 + 56; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l6; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l5 + 60; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l5 + 68; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
C9721::f9721(($l5 + 112) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$l8 = 4294967295;
$t31 = $l5 + 112; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l12 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l12 === 4294967295);
if ($t32) { break 2; }
$t33 = $l5 + 124; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 24; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l5 + 116; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l5 + 16; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l5 + 132; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l11 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l5 + 136; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l10 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l5 + 140; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l9 = unpack('V', $__astroCompiler_M, $t41)[1];
C9635::f9635(($l5 + 56) & 0xFFFFFFFF);
$l7 = $l12;
} while (false);
$t42 = $l5 + 16; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 112; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l5 + 24; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l5 + 120; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = ($l3 === 0);
if ($t48) { break 2; }
$t49 = $l0 + 4; $t50 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0; $t52 = $l8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l5 + 112; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 8; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l5 + 120; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 16; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
break 3;
} while (false);
$t59 = $l6; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l5 + 112; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l6 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l5 + 120; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$l8 = 4294967294;
} while (false);
do {
$t65 = $l5 + 13; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l6 = ord($__astroCompiler_M[$t65]);
$t66 = ($l6 === 255);
if ($t66) { break 1; }
$t67 = $l5 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C11463::f11463($l6, unpack('V', $__astroCompiler_M, $t67)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l5, $l1);
$t68 = $l5 + 1; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$t69 = $l5; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = ((ord($__astroCompiler_M[$t69])) ? (ord($__astroCompiler_M[$t68])) : 0) + 1214912; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 & (ord($__astroCompiler_M[$t70]));
if ($t71) { break 2; }
C11464::f11464(($l5 + 32) & 0xFFFFFFFF, $l1);
$t72 = $l5 + 32; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((unpack('V', $__astroCompiler_M, $t72)[1]) === 4294967295);
if ($t73) { break 2; }
do {
$t74 = C9900::f9900(($l5 + 32) & 0xFFFFFFFF);
$l6 = $t74;
$t75 = (($l6 & 255) === 255);
if ($t75) { break 1; }
C11463::f11463($l6, $l1);
} while (false);
C9006::f9006(($l5 + 32) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = $l0 + 4; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = $l8; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l5 + 112; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 8; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l5 + 120; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 16; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
} while (false);
$t86 = $l0 + 32; $t87 = $l9; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 28; $t89 = $l10; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 24; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
