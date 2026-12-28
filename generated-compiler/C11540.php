<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11540 {
public static function f11540($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 608) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = (($l3 + 20) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 4294967295) & 0xFFFFFFFF;
break 5;
} while (false);
$l1 = 0;
$t5 = 0 + 1280576; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 2; }
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l1 = (($l4 === (unpack('P', $__astroCompiler_M, $t7)[1]))) ? 1234388 : 0;
$l3 = 4;
break 4;
} while (false);
$l1 = 0;
$t8 = 0 + 1280576; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('P', $__astroCompiler_M, $t8)[1];
$t9 = ($l4 !== 0);
if ($t9) { break 2; }
} while (false);
break 2;
} while (false);
$t10 = 0 + 1280592; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l1 = (((unpack('P', $__astroCompiler_M, $t10)[1]) === $l4)) ? 1234388 : 0;
$l3 = 4;
} while (false);
$t11 = $l2 + 12; $t12 = ($l1) ? $l3 : 9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; $t14 = ($l1) ? $l1 : 1234392; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
do {
$t15 = 0 + 1280592; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = ($l5 !== 0);
if ($t16) { break 1; }
$t17 = 0 + 1280600; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('P', $__astroCompiler_M, $t17)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l4 === -1);
if ($t18) { break 3; }
$l5 = __add64($l4, 1);
$t19 = 0 + 1280600; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('P', $__astroCompiler_M, $t19)[1];
$l1 = (int)(($l6 === $l4));
$t20 = 0 + 1280600; $t21 = ($l1) ? $l5 : $l6; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l4 = $l6;
$t22 = ($l1 === 0);
if ($t22) { continue 1; }
break;
}
$t23 = 0 + 1280592; $t24 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
} while (false);
$t25 = $l2 + 16; $t26 = $l5; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
__fill($__astroCompiler_M, ($l2 + 24) & 0xFFFFFFFF, 0, 512);
$t27 = $l2 + 544; $t28 = 0; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l2 + 540; $t30 = 512; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l4 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 536; $t33 = ($l2 + 24) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$l5 = 375 << (32 & 63);
$l7 = $l4 | $l5;
$t35 = $l2 + 584; $t36 = $l7; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$l6 = $l6 | (376 << (32 & 63));
$t37 = $l2 + 576; $t38 = $l6; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$l8 = (378 << (32 & 63)) | ((($l2 + 16) & 0xFFFFFFFF));
$t39 = $l2 + 568; $t40 = $l8; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$l5 = $l5 | ((($l2 + 8) & 0xFFFFFFFF));
$t41 = $l2 + 560; $t42 = $l5; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2 + 552; $t44 = 255; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l2 + 552; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('P', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 592; $t47 = $l4; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l2 + 600; $t49 = ($l2 + 536) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = C11768::f11768(($l2 + 592) & 0xFFFFFFFF, 1234116, 1078904, ($l2 + 560) & 0xFFFFFFFF);
$l1 = $t50;
$t51 = $l2 + 592; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l3 = ord($__astroCompiler_M[$t51]);
do {
do {
do {
$t52 = ($l1 === 0);
if ($t52) { break 1; }
$t53 = (($l3 & 255) !== 255);
if ($t53) { break 2; }
C11769::f11769(1234140, 173, 1234228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = (($l3 & 255) !== 3);
if ($t54) { break 2; }
C11860::f11860((($l2 + 592) & 0xFFFFFFFF) | 4);
break 2;
} while (false);
$t55 = $l2 + 592; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$l4 = unpack('P', $__astroCompiler_M, $t55)[1];
$t56 = $l2 + 552; $t57 = $l4; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
} while (false);
do {
do {
do {
do {
$l1 = (($l4 & 0xFFFFFFFF)) & 255;
$t58 = ($l1 !== 3);
if ($t58) { break 1; }
C11860::f11860((($l2 + 552) & 0xFFFFFFFF) | 4);
break 2;
} while (false);
$t59 = ($l1 === 255);
if ($t59) { break 2; }
} while (false);
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = (((unpack('V', $__astroCompiler_M, $t60)[1]) + 36) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l0 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l0 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 584; $t64 = $l7; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l2 + 576; $t66 = $l6; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 568; $t68 = $l8; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l2 + 560; $t70 = $l5; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
(__indirect($l1, 'I32,I32,I32,I32->'))(($l2 + 592) & 0xFFFFFFFF, $l0, 1078904, ($l2 + 560) & 0xFFFFFFFF);
$t71 = $l2 + 592; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = ((ord($__astroCompiler_M[$t71])) !== 3);
if ($t72) { break 2; }
C11860::f11860(($l2 + 596) & 0xFFFFFFFF);
break 2;
} while (false);
$t73 = $l2 + 544; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = ($l1 > 512);
if ($t74) { break 3; }
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 12; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = (unpack('V', $__astroCompiler_M, $t76)[1]) + 28; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
(__indirect(unpack('V', $__astroCompiler_M, $t77)[1], 'I32,I32,I32,I32->'))(($l2 + 560) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t75)[1], ($l2 + 24) & 0xFFFFFFFF, $l1);
$t78 = $l2 + 560; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$t79 = ((ord($__astroCompiler_M[$t78])) !== 3);
if ($t79) { break 1; }
C11860::f11860(($l2 + 564) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 608) & 0xFFFFFFFF;
return;
} while (false);
C11522::f11522();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 512, 1234404);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
