<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8906 {
public static function f8906($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C10407::f10407(($l3 + 28) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l3 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 44; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = $l3 + 40; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('g', $__astroCompiler_M, $t3)[1];
do {
do {
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 === 4294967294);
if ($t5) { break 1; }
$t6 = $l3 + 60; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 23; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 53; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 45; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l11 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 8; $t14 = $l11; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 23; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 32; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 25; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0 + 17; $t22 = $l11; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0 + 16; $t24 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l0 + 12; $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
__stb($__astroCompiler_M, $t25, pack('g', $t26));
$t27 = $l0 + 8; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__stb($__astroCompiler_M, $t27, pack('g', $t28));
$t29 = $l0 + 4; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
__stb($__astroCompiler_M, $t29, pack('g', $t30));
$t31 = $l0; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t33 = $l4 & 1;
if ($t33) { break 1; }
C10405::f10405(($l3 + 28) & 0xFFFFFFFF, $l1, $l2);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('g', $__astroCompiler_M, $t34)[1];
do {
$t35 = $l3 + 28; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l2 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l2 === 4294967294);
if ($t36) { break 1; }
$t37 = $l3 + 60; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 32; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 52; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 24; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 44; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 16; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 36; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0 + 4; $t50 = $l10; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
__stb($__astroCompiler_M, $t49, pack('g', $t50));
$t51 = $l0; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 5;
} while (false);
$t53 = ((int)(($l9 != $l9))) | ((int)(($l7 != $l7)));
if ($t53) { break 2; }
$t54 = ((int)(($l10 != $l10))) | ((int)(($l8 != $l8)));
if ($t54) { break 2; }
$t55 = C10408::f10408(__f32(__fdiv($l9, (255.0))), __f32(__fdiv($l7, (255.0))), __f32(__fdiv($l8, (255.0))), $l10);
$t56 = $l0 + 5; $t57 = $t55; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 4; $t59 = 1; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l0; $t61 = 4294967294; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 4;
} while (false);
C10406::f10406(($l3 + 28) & 0xFFFFFFFF, $l1, $l2);
$t62 = $l3 + 32; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l10 = unpack('g', $__astroCompiler_M, $t62)[1];
do {
$t63 = $l3 + 28; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l2 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l2 === 4294967294);
if ($t64) { break 1; }
$t65 = $l3 + 60; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 32; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 52; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 24; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 44; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 16; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 36; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0 + 4; $t78 = $l10; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
__stb($__astroCompiler_M, $t77, pack('g', $t78));
$t79 = $l0; $t80 = $l2; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 4;
} while (false);
$l2 = (int)(($l9 != $l9));
$l1 = (int)(($l7 != $l7));
$t81 = $l2 | $l1;
if ($t81) { break 1; }
$l4 = (int)(($l8 != $l8));
$t82 = ((((int)(($l10 != $l10))) | $l4) === 0);
if ($t82) { break 2; }
} while (false);
$t83 = C7522::f7522(20);
$l2 = $t83;
$t84 = $l2 + 16; $t85 = $l10; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
__stb($__astroCompiler_M, $t84, pack('g', $t85));
$t86 = $l2 + 12; $t87 = $l8; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
__stb($__astroCompiler_M, $t86, pack('g', $t87));
$t88 = $l2 + 8; $t89 = $l7; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
__stb($__astroCompiler_M, $t88, pack('g', $t89));
$t90 = $l2 + 4; $t91 = $l9; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
__stb($__astroCompiler_M, $t90, pack('g', $t91));
$t92 = $l2; $t93 = 0; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 8; $t95 = $l2; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 4; $t97 = 4; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
$t98 = $l0; $t99 = 4294967294; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
break 2;
} while (false);
do {
do {
$l8 = __fmin((__fmax($l8, (0.0))), (255.0));
$t100 = ((((int)(($l8 < (4294967296.0)))) & ((int)(($l8 >= (0.0))))) === 0);
if ($t100) { break 1; }
$l5 = __trunc_u32($l8);
break 2;
} while (false);
$l5 = 0;
} while (false);
do {
do {
$l7 = __fmin((__fmax($l7, (0.0))), (255.0));
$t101 = ((((int)(($l7 < (4294967296.0)))) & ((int)(($l7 >= (0.0))))) === 0);
if ($t101) { break 1; }
$l6 = __trunc_u32($l7);
break 2;
} while (false);
$l6 = 0;
} while (false);
$l4 = ($l4) ? 0 : $l5;
$l1 = ($l1) ? 0 : $l6;
do {
do {
$l7 = __fmin((__fmax($l9, (0.0))), (255.0));
$t102 = ((((int)(($l7 < (4294967296.0)))) & ((int)(($l7 >= (0.0))))) === 0);
if ($t102) { break 1; }
$l5 = __trunc_u32($l7);
break 2;
} while (false);
$l5 = 0;
} while (false);
$t103 = C10409::f10409(($l2) ? 0 : $l5, $l1, $l4, $l10);
$t104 = $l0 + 5; $t105 = $t103; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = 1; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
$t108 = $l0; $t109 = 4294967294; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
