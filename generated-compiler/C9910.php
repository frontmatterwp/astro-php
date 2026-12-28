<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9910 {
public static function f9910($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l8 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l7 | $l2;
$t4 = $l6 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l6 + 13; $t7 = $l8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l6 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
do {
do {
do {
do {
do {
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 0);
if ($t12) { break 1; }
C7624::f7624(($l6 + 92) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
do {
$t13 = $l6 + 92; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) !== 4294967294);
if ($t14) { break 1; }
$t15 = $l4; $t16 = 0; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l6 + 96; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l11 = unpack('P', $__astroCompiler_M, $t17)[1];
$t18 = $l6 + 128; $t19 = 4294967294; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l6 + 132; $t21 = $l11; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
C9908::f9908($l5, ($l6 + 128) & 0xFFFFFFFF);
break 3;
} while (false);
C7432::f7432(($l6 + 92) & 0xFFFFFFFF);
} while (false);
C9911::f9911(($l6 + 56) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
do {
$t22 = $l6 + 56; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l7 === 4294967294);
if ($t23) { break 1; }
$t24 = $l6 + 64; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l6 + 16; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l6 + 72; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 24; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l6 + 60; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l6 + 88; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l6 + 84; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l6 + 80; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
break 3;
} while (false);
$l7 = ($l6 + 60) & 0xFFFFFFFF;
$t34 = $l7 + 16; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l6 + 168; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l7 + 8; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l6 + 160; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l7; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l6 + 152; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C7624::f7624(($l6 + 92) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
do {
do {
$t43 = $l6 + 92; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) !== 4294967294);
if ($t44) { break 1; }
$t45 = $l6 + 96; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$l11 = unpack('P', $__astroCompiler_M, $t45)[1];
C7438::f7438(((($l6 + 128) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, ((($l6 + 152) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF);
C9908::f9908($l5, $l7);
$t46 = $l6 + 128; $t47 = $l11; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
C9908::f9908($l5, ($l6 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
C9908::f9908($l5, $l7);
C7432::f7432(($l6 + 92) & 0xFFFFFFFF);
} while (false);
$t48 = $l4; $t49 = 1; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
} while (false);
C9721::f9721(($l6 + 92) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$l7 = 4294967295;
$t50 = $l6 + 92; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l8 === 4294967295);
if ($t51) { break 2; }
$t52 = $l6 + 104; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l6 + 24; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l6 + 96; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l6 + 16; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l6 + 112; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l10 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l6 + 116; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l6 + 120; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l5 = unpack('V', $__astroCompiler_M, $t60)[1];
} while (false);
$t61 = ($l3 === 0);
if ($t61) { break 2; }
$t62 = $l0 + 4; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l6 + 16; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 8; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l6 + 24; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 16; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
break 3;
} while (false);
$l7 = 4294967294;
} while (false);
do {
$t72 = $l6 + 13; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l4 = ord($__astroCompiler_M[$t72]);
$t73 = ($l4 === 255);
if ($t73) { break 1; }
$t74 = $l6 + 8; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C11463::f11463($l4, unpack('V', $__astroCompiler_M, $t74)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l6, $l1);
$t75 = $l6 + 1; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$t76 = $l6; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$t77 = ((ord($__astroCompiler_M[$t76])) ? (ord($__astroCompiler_M[$t75])) : 0) + 1214912; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 & (ord($__astroCompiler_M[$t77]));
if ($t78) { break 2; }
C11464::f11464(($l6 + 32) & 0xFFFFFFFF, $l1);
$t79 = $l6 + 32; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = ((unpack('V', $__astroCompiler_M, $t79)[1]) === 4294967295);
if ($t80) { break 2; }
do {
$t81 = C9900::f9900(($l6 + 32) & 0xFFFFFFFF);
$l4 = $t81;
$t82 = (($l4 & 255) === 255);
if ($t82) { break 1; }
C11463::f11463($l4, $l1);
} while (false);
C9006::f9006(($l6 + 32) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = $l0 + 4; $t84 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l6 + 16; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 8; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l6 + 24; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 16; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
} while (false);
$t93 = $l0 + 32; $t94 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 28; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 24; $t98 = $l10; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
