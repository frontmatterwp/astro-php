<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1637 {
public static function f1637($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 4);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 20; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l7 = ord($__astroCompiler_M[$t6]);
$t7 = ((ord($__astroCompiler_M[$t5])) & $l7) & 255;
if ($t7) { break 3; }
$t8 = $l0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 4; }
do {
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l8;
if ($t11) { break 1; }
$t12 = $l2 + 352; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C6155::f6155(($l3 + 64) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t12)[1]);
do {
$t13 = $l3 + 80; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = unpack('V', $__astroCompiler_M, $t13)[1];
if ($t14) { break 1; }
$t15 = $l3 + 64; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2690::f2690($l2, unpack('V', $__astroCompiler_M, $t15)[1]);
break 6;
} while (false);
$t16 = $l3 + 88; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 56; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 80; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('P', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 48; $t21 = $l10; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 72; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 40; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l3 + 64; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 32; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = ((($l10 & 0xFFFFFFFF)) === 0);
if ($t28) { break 3; }
$l8 = ($l3 + 32) & 0xFFFFFFFF;
} while (false);
$t29 = C7015::f7015($l8, ($l0 + 1) & 0xFFFFFFFF);
$t30 = $t29;
if ($t30) { break 3; }
break 4;
} while (false);
C11753::f11753(1094512, 40, 1098920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1098896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l2 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C2507::f2507(($l3 + 32) & 0xFFFFFFFF, 1098912, 6, unpack('V', $__astroCompiler_M, $t31)[1]);
$t32 = $l2 + 308; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l0 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 40; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l3 + 72; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 32; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 64; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = C5774::f5774(($l2 + 224) & 0xFFFFFFFF, $l0, ($l3 + 64) & 0xFFFFFFFF);
C2508::f2508(($l3 + 24) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 32) & 0xFFFFFFFF, $t39, 1);
$t40 = $l3 + 28; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l8 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 352; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l9 = unpack('V', $__astroCompiler_M, $t41)[1];
C1105::f1105(($l3 + 16) & 0xFFFFFFFF, $l9, 0, 0, $l6, $l5);
$t42 = $l2 + 352; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l0 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l3 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
C6156::f6156(($l3 + 100) & 0xFFFFFFFF, $l7);
$t44 = $l3 + 108; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2474::f2474(($l3 + 8) & 0xFFFFFFFF, ($l3 + 100) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], $l0);
$t45 = $l3 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C1105::f1105($l3, $l0, 0, 0, unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
$t47 = $l3 + 72; $t48 = 5; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
$t49 = $l3 + 68; $t50 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 64; $t52 = 5; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l3 + 4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 76; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C1141::f1141(($l3 + 32) & 0xFFFFFFFF, $l9, ($l3 + 64) & 0xFFFFFFFF);
$t56 = $l4 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l0 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
do {
do {
$t58 = $l2 + 352; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l6 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l6 + 8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l4 + 16; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l2 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l2 < 44);
if ($t61) { break 1; }
$l2 = (($l2 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t62 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = ($l2 < (unpack('V', $__astroCompiler_M, $t62)[1]));
if ($t63) { break 1; }
$t64 = $l4 + 16; $t65 = $l2; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 2;
} while (false);
$t66 = C7214::f7214($l6, 4, 44);
$l2 = $t66;
$t67 = ($l2 === 0);
if ($t67) { break 3; }
} while (false);
$t68 = $l2 + 16; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 12; $t71 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 8; $t73 = 7; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = $l2 + 4; $t75 = $l0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l2; $t77 = $l5; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 32; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l2 + 20; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 40; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 28; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l2 + 40; $t85 = 0; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l2 + 36; $t87 = 4294967295; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l1 + 4; $t89 = $l2; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1; $t91 = 22; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
