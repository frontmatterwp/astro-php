<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4211 {
public static function f4211($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 16; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l3 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l12 = unpack('P', $__astroCompiler_M, $t2)[1];
do {
do {
do {
do {
do {
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = (((unpack('P', $__astroCompiler_M, $t3)[1]) & 0xFFFFFFFF)) & 255;
$t4 = ($l6 === 80);
if ($t4) { break 1; }
$t5 = ($l6 !== 19);
if ($t5) { break 8; }
$t6 = $l5;
if ($t6) { break 2; }
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 4; }
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4227::f4227(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
$l6 = $t11;
break 3;
} while (false);
$l13 = __shru64($l12, 32);
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l6;
if ($t13) { break 4; }
$l7 = ($l13 & 0xFFFFFFFF);
break 5;
} while (false);
$t14 = C4228::f4228(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
$l6 = $t14;
} while (false);
C3573::f3573($l3, $l6);
} while (false);
C4222::f4222(($l2 + 32) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 32; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
continue 3;
} while (false);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C4229::f4229(($l12 & 0xFFFFFFFF), ($l13 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
C3573::f3573($l3, $t18);
$t19 = $l1 + 288; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l12 = unpack('P', $__astroCompiler_M, $t19)[1];
$l7 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
} while (false);
$l8 = ($l12 & 0xFFFFFFFF);
do {
$t20 = $l1 + 552; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
$t22 = C4230::f4230($l8, $l7);
C3573::f3573($l3, $t22);
} while (false);
do {
$t23 = ($l6 === 0);
if ($t23) { break 1; }
C4231::f4231(($l2 + 64) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 68; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C3741::f3741($l4, $l6, ($l6 + (__mul32((unpack('V', $__astroCompiler_M, $t25)[1]), 24))) & 0xFFFFFFFF, $l2);
continue 2;
} while (false);
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
C4231::f4231(($l2 + 48) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 52; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = unpack('V', $__astroCompiler_M, $t27)[1];
$l13 = __mul64($l7, 24);
$t28 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
if ($t28) { break 3; }
$l6 = ($l13 & 0xFFFFFFFF);
$t29 = (__s32($l6) <= __s32(4294967295));
if ($t29) { break 4; }
$t30 = $l2 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
do {
do {
$t31 = $l6;
if ($t31) { break 1; }
$l10 = 4;
break 2;
} while (false);
do {
$t32 = $l9 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l11 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l11 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l6 > $l10);
if ($t34) { break 1; }
$l10 = (($l10 - $l6) & 0xFFFFFFFF) & 4294967292;
$t35 = $l11; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ($l10 < (unpack('V', $__astroCompiler_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l11 + 16; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$t39 = C7214::f7214($l9, 4, $l6);
$l10 = $t39;
$t40 = ($l10 === 0);
if ($t40) { break 6; }
} while (false);
$t41 = $l2 + 76; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 68; $t44 = 0; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 64; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 72; $t48 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C3741::f3741(($l2 + 64) & 0xFFFFFFFF, $l8, ($l8 + (__mul32($l7, 24))) & 0xFFFFFFFF, $l2);
$t49 = $l2 + 72; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l4 + 8; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 64; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 8; $t56 = $l12; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = $l2 + 44; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 12; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 36; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 4; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 8; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 16; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l2 + 16; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 24; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l2 + 24; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 32; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l0; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1146::f1146();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7227::f7227();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
