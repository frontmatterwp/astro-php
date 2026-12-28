<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3008 {
public static function f3008($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 44; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C5931::f5931(($l4 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t1)[1]) + 8) & 0xFFFFFFFF);
do {
do {
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l6;
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 12) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + $l7) & 0xFFFFFFFF;
$l8 = ($l8 + 48) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t6 = $l6;
if ($t6) { continue 1; }
break;
}
} while (false);
do {
do {
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$l8 = ($l6 + $l7) & 0xFFFFFFFF;
$t8 = $l8;
if ($t8) { break 1; }
$l8 = 255;
$l7 = 0;
$t9 = $l1 + 124; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 0);
if ($t10) { break 2; }
$t11 = $l2 + 41; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = C6174::f6174(ord($__astroCompiler_M[$t11]));
break 2;
} while (false);
$t13 = $l3 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
C1182::f1182(($l4 + 16) & 0xFFFFFFFF, $l8, $l9);
$t14 = $l2 + 20; $t15 = $l9; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 12; $t17 = 0; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 8; $t20 = 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C1421::f1421(($l4 + 16) & 0xFFFFFFFF, $l8, ($l8 + (__mul32($l6, 20))) & 0xFFFFFFFF, $l4);
do {
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = $l5 + 44; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l8 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 48);
$t24 = $l8 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l7 === 0);
if ($t25) { break 2; }
$t26 = $l4 + 32; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
do {
$t28 = C2729::f2729($l8);
$t29 = $t28;
if ($t29) { break 1; }
$l9 = ($l8 + 4) & 0xFFFFFFFF;
$t30 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l9; $t32 = 0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 56; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 52; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 48; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 44; $t41 = $l8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 40; $t43 = ($l9 + (__mul32($l5, 20))) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 36; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 60; $t47 = ($l4 + 32) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C1412::f1412(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF, $l4);
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l8 = ($l8 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t48 = $l1 + 124; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = ((ord($__astroCompiler_M[$t48])) === 0);
if ($t49) { break 1; }
do {
$t50 = $l2 + 41; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = C6174::f6174(ord($__astroCompiler_M[$t50]));
$t52 = $t51;
if ($t52) { break 1; }
$t53 = C2885::f2885($l1);
$t54 = ($t53 === 0);
if ($t54) { break 2; }
$t55 = $l1 + 12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$l7 = ($l8 + 4294967272) & 0xFFFFFFFF;
$t56 = $l1 + 12; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l7; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l6 = ord($__astroCompiler_M[$t58]);
$t59 = ($l6 === 255);
if ($t59) { break 2; }
$t60 = (($l8 + 4294967292) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l2 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = (($l8 + 4294967288) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$l7 = ord($__astroCompiler_M[$t61]);
$t62 = (($l8 + 4294967280) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l5 = ord($__astroCompiler_M[$t62]);
$t63 = (($l8 + 4294967284) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l9 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = (($l8 + 4294967276) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C1409::f1409(($l4 + 36) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t64)[1]);
C2736::f2736(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
C1409::f1409(($l4 + 36) & 0xFFFFFFFF, $l5, $l9);
C2736::f2736(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t65 = (($l7 & 255) === 255);
if ($t65) { break 2; }
C1409::f1409(($l4 + 36) & 0xFFFFFFFF, $l7, $l2);
C2736::f2736(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
$t66 = C2885::f2885(($l1 + 24) & 0xFFFFFFFF);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$t68 = $l1 + 36; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l8 = unpack('V', $__astroCompiler_M, $t68)[1];
$l7 = ($l8 + 4294967288) & 0xFFFFFFFF;
$t69 = $l1 + 36; $t70 = $l7; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l7; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = (($l8 + 4294967292) & 0xFFFFFFFF); if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
C1409::f1409(($l4 + 36) & 0xFFFFFFFF, ord($__astroCompiler_M[$t71]), unpack('V', $__astroCompiler_M, $t72)[1]);
C2736::f2736(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
} while (false);
$t73 = $l3 + 352; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C1184::f1184($l4, unpack('V', $__astroCompiler_M, $t73)[1], 0, 0, ($l4 + 16) & 0xFFFFFFFF);
$l8 = 10;
$t74 = $l4 + 4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l7 = unpack('V', $__astroCompiler_M, $t74)[1];
} while (false);
$t75 = $l0 + 4; $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = $l8; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
