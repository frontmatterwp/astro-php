<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4660 {
public static function f4660($l0, $l1, $l2) {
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
$l15 = 0;
$l16 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$t0 = $l3 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 36; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 48; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$l7 = ($l5 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l3 + 56; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l8 = ($l2 + 268) & 0xFFFFFFFF;
$l9 = ($l2 + 320) & 0xFFFFFFFF;
$l10 = 4;
$l11 = 0;
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = ($l12 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t11 = ($l5 === $l7);
if ($t11) { break 1; }
$t12 = (($l5 + 4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l13 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 3; }
$t15 = ($l6 === $l12);
if ($t15) { break 4; }
$t16 = $l3 + 60; $t17 = $l12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 52; $t19 = ($l5 + 8) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l13; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l13 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C4636::f4636(unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
C3547::f3547($l0, $l2, $t22);
C3921::f3921(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
$t23 = $l3 + 60; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 52; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C3921::f3921(($l3 + 52) & 0xFFFFFFFF);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 44; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 16; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l0 + 28; $t34 = 4294967295; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 24; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
$t40 = $l13 + 24; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 88; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l13 + 16; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 80; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l13 + 8; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 72; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l13; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 64; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
C4668::f4668(($l3 + 24) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l2);
$t52 = $l3 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l13 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l3 + 24; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$l14 = ord($__astroCompiler_M[$t53]);
do {
$t54 = $l3 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ($l11 !== (unpack('V', $__astroCompiler_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = C2393::f2393(($l3 + 36) & 0xFFFFFFFF, $l11, 1);
$t57 = (($t56 & 255) !== 2);
if ($t57) { break 4; }
$t58 = $l3 + 36; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l10 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3 + 40; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l11 = unpack('V', $__astroCompiler_M, $t59)[1];
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l15 = ($l10 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t60 = $l15 + 4; $t61 = $l13; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l15; $t63 = $l14 & 1; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t64 = $l3 + 40; $t65 = $l11; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
continue 4;
} while (false);
$t66 = $l13 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l13; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l14 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l13 + 12; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l15 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l3 + 68; $t70 = $l15; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l13 + 8; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$l13 = ord($__astroCompiler_M[$t71]);
$t72 = $l3 + 64; $t73 = $l13; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
do {
$t74 = C6182::f6182(($l3 + 64) & 0xFFFFFFFF);
$t75 = $t74; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l16 = ord($__astroCompiler_M[$t75]);
$t76 = ((($l16 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t76) { break 1; }
$t77 = ($l16 === 7);
if ($t77) { break 1; }
C6306::f6306(($l3 + 16) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t78 = $l3 + 16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l3 + 20; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = C4638::f4638(unpack('V', $__astroCompiler_M, $t78)[1], unpack('V', $__astroCompiler_M, $t79)[1]);
C3573::f3573($l9, $t80);
} while (false);
do {
$t81 = C3687::f3687($l8, $l1);
$l16 = $t81;
$t82 = ($l16 === 0);
if ($t82) { break 1; }
$t83 = $l16; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l16 + 4; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = C3605::f3605(unpack('V', $__astroCompiler_M, $t83)[1], unpack('V', $__astroCompiler_M, $t84)[1]);
C3573::f3573($l9, $t85);
} while (false);
C4168::f4168(($l3 + 8) & 0xFFFFFFFF, $l13, $l15, $l2);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t86 = $l2 + 544; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l3 + 8; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 12; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = C2779::f2779(unpack('V', $__astroCompiler_M, $t86)[1], $l14, $l4, ord($__astroCompiler_M[$t87]), unpack('V', $__astroCompiler_M, $t88)[1]);
$l4 = $t89;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
