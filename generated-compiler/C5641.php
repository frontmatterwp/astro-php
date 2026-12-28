<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5641 {
public static function f5641($l0, $l1, $l2) {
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
$l17 = 0;
$l18 = 0;
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === $l5);
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l7 = (($l5 - $l4) & 0xFFFFFFFF) >> (2 & 31);
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$l10 = ((($l3 + 92) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l11 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = 0 + 1148448; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l17 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = 0 + 1148440; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l18 = unpack('P', $__astroCompiler_M, $t8)[1];
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
(__indirect($l6, 'I32,I32,I32->'))(($l3 + 40) & 0xFFFFFFFF, $l11, ($l4 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t9 = $l3 + 40; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 56; $t11 = $l17; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 48; $t13 = $l18; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = C5642::f5642($l9, $l8, $l0);
$l1 = $t14;
$t15 = $l1 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 80; $t18 = 239; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 76; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 68; $t22 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 72; $t24 = ($l0 + (__mul32($l5, 24))) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5644::f5644(($l3 + 32) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t25 = $l3 + 36; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l0 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l0 === 0);
if ($t26) { break 1; }
$t27 = $l3 + 32; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C5645::f5645(($l3 + 24) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t27)[1]);
$t28 = $l3 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) !== 1);
if ($t29) { continue 7; }
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l5 >= $l13);
if ($t32) { break 2; }
do {
$t33 = $l0 + 20; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l13 = ord($__astroCompiler_M[$t33]);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = ((unpack('V', $__astroCompiler_M, $t34)[1]) + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t35 = $l5 + 20; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ($l13 !== (ord($__astroCompiler_M[$t35])));
if ($t36) { break 1; }
$l14 = 1;
$t37 = $l0 + 22; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l15 = ord($__astroCompiler_M[$t37]);
$t38 = (($l15 & 24) === 0);
if ($t38) { break 4; }
$t39 = $l5 + 22; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l16 = ord($__astroCompiler_M[$t39]);
$t40 = ($l15 === $l16);
if ($t40) { break 4; }
$t41 = (($l16 & 24) === 0);
if ($t41) { break 4; }
$t42 = $l0 + 21; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 21; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l14 = (int)(((ord($__astroCompiler_M[$t42])) !== (ord($__astroCompiler_M[$t43]))));
break 4;
} while (false);
$l14 = 0;
$t44 = $l13;
if ($t44) { continue 7; }
break 4;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
C5392::f5392(($l3 + 48) & 0xFFFFFFFF);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t45 = ($l12 !== $l7);
if ($t45) { continue 7; }
break 8;
} while (false);
C11779::f11779($l5, $l13, 1153848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = ($l13 === 0);
if ($t46) { break 1; }
$t47 = ($l14 === 0);
if ($t47) { continue 4; }
$t48 = $l0 + 21; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = $l5 + 21; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ((ord($__astroCompiler_M[$t48])) === (ord($__astroCompiler_M[$t49])));
if ($t50) { break 2; }
$t51 = $l2 + 116; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ((ord($__astroCompiler_M[$t51])) === 0);
if ($t52) { break 2; }
C3367::f3367(($l3 + 16) & 0xFFFFFFFF, $l0);
$t53 = $l0 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l13 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l0 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l5 + 12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l14 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l5 + 16; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l5 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 16; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l3 + 84; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l3 + 144; $t61 = 10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 140; $t63 = ($l3 + 84) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C5646::f5646(($l3 + 92) & 0xFFFFFFFF, 1077417, ($l3 + 140) & 0xFFFFFFFF);
$t64 = C5395::f5395(1152301, 4, ($l3 + 92) & 0xFFFFFFFF);
$l15 = $t64;
$t65 = $l3 + 156; $t66 = 10; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 152; $t68 = ($l3 + 84) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
C5646::f5646(($l3 + 140) & 0xFFFFFFFF, 1074484, ($l3 + 152) & 0xFFFFFFFF);
C7096::f7096(($l3 + 92) & 0xFFFFFFFF, ($l3 + 140) & 0xFFFFFFFF, $l14, $l5);
C5247::f5247($l10, $l13, $l0, 1150023, 29);
$t69 = C5308::f5308($l15, ($l3 + 92) & 0xFFFFFFFF);
$l0 = $t69;
break 3;
} while (false);
$t70 = $l2 + 116; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = ((ord($__astroCompiler_M[$t70])) === 0);
if ($t71) { continue 3; }
$t72 = $l0 + 21; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$t73 = $l5 + 21; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = (($l14 & ((int)(((ord($__astroCompiler_M[$t72])) === (ord($__astroCompiler_M[$t73])))))) === 0);
if ($t74) { continue 3; }
} while (false);
$t75 = $l5 + 12; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l13 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l5 + 16; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l2 + 72; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 + 76; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
C7106::f7106(($l3 + 8) & 0xFFFFFFFF, $l13, $l5, unpack('V', $__astroCompiler_M, $t77)[1], unpack('V', $__astroCompiler_M, $t78)[1]);
$t79 = $l3 + 8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l3 + 12; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 12; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 16; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = C5647::f5647(unpack('V', $__astroCompiler_M, $t79)[1], unpack('V', $__astroCompiler_M, $t80)[1], $l13, $l5, unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1]);
$l0 = $t83;
} while (false);
C5648::f5648($l2, $l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
