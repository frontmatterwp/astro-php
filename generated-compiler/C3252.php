<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3252 {
public static function f3252($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = ($l0 === 0);
if ($t1) { break 1; }
$t2 = ($l0 === 2);
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (((ord($__astroCompiler_M[$t3])) & 255) !== 11);
if ($t4) { break 1; }
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 33; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 1; }
$t8 = $l2 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, $l4);
do {
do {
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 11);
if ($t10) { break 1; }
$t11 = $l3 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__copy($__astroCompiler_M, ($l3 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], 36);
$t12 = C2972::f2972(($l3 + 28) & 0xFFFFFFFF);
$l5 = $t12;
$t13 = C2647::f2647(($l2 + 224) & 0xFFFFFFFF, $l5);
$l0 = $t13;
$t14 = $l0; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$t15 = $l0; $t16 = ((ord($__astroCompiler_M[$t14]) | (ord($__astroCompiler_M[$t14 + 1]) << 8))) & 8183; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255);
$t17 = $l3 + 48; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 60; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 0);
if ($t19) { break 2; }
do {
do {
do {
$t20 = $l2 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) !== 1);
if ($t21) { break 1; }
$l6 = ($l2 + 24) & 0xFFFFFFFF;
C2739::f2739(($l3 + 8) & 0xFFFFFFFF, $l6);
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l0 = ord($__astroCompiler_M[$t22]);
$t23 = ($l0 === 6);
if ($t23) { break 2; }
$t24 = ($l0 !== 255);
if ($t24) { break 3; }
C11809::f11809(1099396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1099428, 44, 1099472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l0 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C2773::f2773($l3, $l4, unpack('V', $__astroCompiler_M, $t26)[1], unpack('V', $__astroCompiler_M, $t27)[1], ord($__astroCompiler_M[$t28]), unpack('V', $__astroCompiler_M, $t29)[1]);
$t30 = $l3 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C2734::f2734($l6, 12, unpack('V', $__astroCompiler_M, $t30)[1]);
break 3;
} while (false);
C11753::f11753(1094512, 40, 1099412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1111440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l3 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l7 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 40; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l8 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 36; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l3 + 61; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l10 = ord($__astroCompiler_M[$t34]);
$t35 = $l3 + 32; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 28; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l12 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
do {
$t37 = $l4 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l6 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l0 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l0 < 72);
if ($t39) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t40 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ($l0 < (unpack('V', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l6 + 16; $t43 = $l0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = C7214::f7214($l4, 4, 72);
$l0 = $t44;
$t45 = $l0;
if ($t45) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l0 + 69; $t47 = 0; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l0 + 67; $t49 = 0; if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$t50 = $l0 + 66; $t51 = $l10; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l0 + 64; $t53 = 1; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255);
$t54 = $l0 + 60; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 56; $t57 = 4294967295; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 52; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 48; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 44; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 40; $t65 = 0; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 36; $t67 = $l9; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 16; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 4; $t71 = $l11; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = $l12; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 4; $t75 = $l0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1; $t77 = 19; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
