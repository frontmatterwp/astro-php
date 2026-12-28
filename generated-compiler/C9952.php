<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9952 {
public static function f9952($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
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
C9051::f9051(($l5 + 60) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t11 = $l5 + 65; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l6 = ord($__astroCompiler_M[$t11]);
$t12 = $l5 + 64; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l8 = ord($__astroCompiler_M[$t12]);
do {
do {
$t13 = $l5 + 60; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l7 === 4294967294);
if ($t14) { break 1; }
$t15 = $l5 + 68; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l5 + 16; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l5 + 76; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l5 + 24; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l5 + 84; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l5 + 32; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 66; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$l9 = (((ord($__astroCompiler_M[$t24]) | (ord($__astroCompiler_M[$t24 + 1]) << 8))) << (16 & 31)) & 0xFFFFFFFF;
$t25 = $l5 + 88; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 92; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l11 = unpack('V', $__astroCompiler_M, $t26)[1];
break 2;
} while (false);
C9721::f9721(($l5 + 60) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$l7 = 4294967295;
do {
$t27 = $l5 + 60; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l12 === 4294967295);
if ($t28) { break 1; }
$t29 = $l5 + 80; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l5 + 32; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5 + 72; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 24; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l5 + 64; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l5 + 16; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l5 + 84; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l10 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l5 + 88; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l11 = unpack('V', $__astroCompiler_M, $t39)[1];
$l9 = 0;
$l8 = $l12;
$l6 = 0;
break 2;
} while (false);
$l9 = 0;
$l7 = 4294967294;
} while (false);
$l8 = (((($l6 & 255) << (8 & 31)) & 0xFFFFFFFF) | $l9) | ($l8 & 255);
do {
do {
do {
$t40 = ($l7 === 4294967294);
if ($t40) { break 1; }
$t41 = $l3;
if ($t41) { break 2; }
} while (false);
do {
$t42 = $l5 + 13; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l6 = ord($__astroCompiler_M[$t42]);
$t43 = ($l6 === 255);
if ($t43) { break 1; }
$t44 = $l5 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C11463::f11463($l6, unpack('V', $__astroCompiler_M, $t44)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l5, $l1);
$t45 = $l5 + 1; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) ? (ord($__astroCompiler_M[$t45])) : 0) + 1214912; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = $l2 & (ord($__astroCompiler_M[$t47]));
if ($t48) { break 2; }
C11464::f11464(($l5 + 36) & 0xFFFFFFFF, $l1);
$t49 = $l5 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) === 4294967295);
if ($t50) { break 2; }
do {
$t51 = C9900::f9900(($l5 + 36) & 0xFFFFFFFF);
$l6 = $t51;
$t52 = (($l6 & 255) === 255);
if ($t52) { break 1; }
C11463::f11463($l6, $l1);
} while (false);
C9006::f9006(($l5 + 36) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l0 + 4; $t54 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l0; $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l5 + 16; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 8; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l5 + 24; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 16; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l5 + 32; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 24; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 2;
} while (false);
$t66 = $l0 + 4; $t67 = $l8; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 16; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 8; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l5 + 24; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 16; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 32; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 24; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$t79 = $l0 + 32; $t80 = $l11; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 28; $t82 = $l10; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
