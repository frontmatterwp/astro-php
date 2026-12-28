<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5327 {
public static function f5327($l0, $l1, $l2, $l3, $l4) {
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
$l13 = 0;
$l14 = 0;
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l6);
if ($t1) { break 1; }
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (($l7 < 8)) ? $l7 : (__mul32(($l8 >> (3 & 31)), 7));
$t3 = ($l2 <= ($l9 >> (1 & 31)));
if ($t3) { break 1; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
C5315::f5315(($l5 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 16, (($l2 > $l9)) ? $l2 : $l9, $l4);
$t4 = $l5 + 56; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l9 === 0);
if ($t7) { break 5; }
$t8 = $l5 + 68; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l5 + 40; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l5 + 60; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l5 + 32; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l5 + 28; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l5 + 24; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 20; $t19 = $l9; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l14 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 64; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 60; $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 56; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l5 + 48; $t29 = ($l14 ^ -1) & -9187201950435737472; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l6 === 0);
if ($t30) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t31 = $l5 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = (unpack('V', $__astroCompiler_M, $t31)[1]) & 1;
if ($t32) { break 2; }
$t33 = $l5 + 64; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 64; $t35 = ($l2 + 8) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 56; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l5 + 56; $t38 = ((unpack('V', $__astroCompiler_M, $t36)[1]) + 8) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 8; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 48; $t41 = ((unpack('P', $__astroCompiler_M, $t39)[1]) ^ -1) & -9187201950435737472; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = $l5 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l2 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l5 + 60; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l6 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + 4294967295) & 0xFFFFFFFF;
$t44 = $l5 + 60; $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 56; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l2 = ($l2 + (unpack('V', $__astroCompiler_M, $t46)[1])) & 0xFFFFFFFF;
$t47 = C5328::f5328($l5, $l1, $l2);
$t48 = C5317::f5317($l9, $t47);
$l4 = $t48;
$t49 = $l5 + 32; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = ((unpack('V', $__astroCompiler_M, $t49)[1]) + ((($l4 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = ((unpack('V', $__astroCompiler_M, $t50)[1]) + ((($l2 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t51 = $l2 + 8; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l4 + 8; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l2; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l4; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l2 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l5 + 44; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 40; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l5 + 40; $t62 = ((unpack('V', $__astroCompiler_M, $t60)[1]) - $l2) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C3709::f3709($l1, $l9);
C5318::f5318(($l5 + 20) & 0xFFFFFFFF);
break 3;
} while (false);
C3711::f3711($l1);
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l2 = $l4;
$t63 = ($l2 === $l8);
if ($t63) { break 1; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t64 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l9 = unpack('V', $__astroCompiler_M, $t64)[1];
$l10 = ($l9 + $l2) & 0xFFFFFFFF;
$t65 = $l10; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = ((ord($__astroCompiler_M[$t65])) !== 128);
if ($t66) { continue 3; }
$l11 = ($l9 + ((($l2 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t67 = C5328::f5328($l5, $l1, $l2);
$l14 = $t67;
$l12 = $l7 & (($l14 & 0xFFFFFFFF));
$t68 = C5300::f5300($l1, $l14);
$l13 = $t68;
$t69 = ((((($l2 - $l12) & 0xFFFFFFFF) ^ (($l13 - $l12) & 0xFFFFFFFF)) & $l7) < 8);
if ($t69) { break 3; }
$l12 = ($l9 + ((($l13 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t70 = C5319::f5319($l1, $l13, $l14);
$t71 = (($t70 & 255) === 255);
if ($t71) { break 1; }
C3381::f3381($l11, $l12, 4);
continue 2;
} while (false);
break;
}
$t72 = $l10; $t73 = 255; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = (((($l9 + ($l7 & (($l2 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t75 = 255; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$t76 = $l11 + 8; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l12 + 8; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l11; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l12; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
continue 3;
} while (false);
$t82 = $l1 + 8; $t83 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - $l6) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 4;
} while (false);
C1218::f1218($l1, $l2, $l14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5320::f5320($l4);
$l4 = 0;
break 2;
} while (false);
$l4 = 4294967295;
} while (false);
} while (false);
$t84 = $l0 + 4; $t85 = $l2; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0; $t87 = $l4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
