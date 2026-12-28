<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3302 {
public static function f3302($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ((($l4 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t1) { break 1; }
$t2 = ($l4 !== 7);
if ($t2) { break 3; }
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C1162::f1162(((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF, 1099156);
$t5 = $t4;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = C1974::f1974(($l1 + 8) & 0xFFFFFFFF);
$t7 = C6158::f6158($t6, 1099164, 5, 1099169, 11);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
} while (false);
$t9 = $l1 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 23);
if ($t13) { break 1; }
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
C3449::f3449(($l3 + 56) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t15 = $l3 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 4294967288) & 0xFFFFFFFF;
$t16 = $l3 + 56; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ((($l4 + 8) & 0xFFFFFFFF) === $l6);
if ($t17) { break 9; }
$t18 = $l4; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$l1 = (ord($__astroCompiler_M[$t18]) | (ord($__astroCompiler_M[$t18 + 1]) << 8));
$t19 = ($l1 === 7);
if ($t19) { break 2; }
do {
$t20 = ($l1 === 40);
if ($t20) { break 1; }
$t21 = ($l1 === 61);
if ($t21) { break 7; }
$t22 = ($l1 === 166);
if ($t22) { break 4; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t23 = C2765::f2765($l1);
$t24 = ($t23 === 0);
if ($t24) { continue 2; }
break 10;
} while (false);
break;
}
$t25 = (($l4 + 4) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l4 = ord($__astroCompiler_M[$t26]);
$t27 = ($l4 + 4294967248) & 0xFFFFFFFF;
if ($t27 === 0) { break 3; } elseif ($t27 === 1) { break 4; } else { break 6; }
} while (false);
$t28 = (($l4 + 4) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C6145::f6145(($l3 + 68) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t28)[1]) + 8) & 0xFFFFFFFF);
$t29 = $l3 + 68; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ((unpack('V', $__astroCompiler_M, $t29)[1]) === 4294967294);
if ($t30) { break 7; }
$t31 = $l3 + 76; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 88; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 68; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 80; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 352; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
C3367::f3367(($l3 + 40) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t38 = $l3 + 40; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l3 + 44; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C2474::f2474(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], $l1);
$t40 = $l3 + 36; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l7 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l3 + 32; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
C1510::f1510(($l3 + 80) & 0xFFFFFFFF);
break 6;
} while (false);
$t42 = $l2 + 160; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 164; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 352; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2474::f2474(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1]);
$t45 = $l3 + 28; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l7 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l8 = unpack('V', $__astroCompiler_M, $t46)[1];
break 5;
} while (false);
$t47 = $l1 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C6136::f6136(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t47)[1]);
$t48 = $l3 + 48; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l8 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l8 === 0);
if ($t49) { break 5; }
$t50 = $l3 + 52; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
break 4;
} while (false);
$t51 = $l1 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l1 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l1 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l7 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l1 + 24; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l8 = unpack('V', $__astroCompiler_M, $t53)[1];
break 3;
} while (false);
$t54 = (($l4 + 4) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ord($__astroCompiler_M[$t55]);
if ($t56) { break 3; }
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l1 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l1 + 12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l7 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l1 + 8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l8 = unpack('V', $__astroCompiler_M, $t59)[1];
break 2;
} while (false);
$t60 = $l4;
if ($t60) { break 2; }
$t61 = $l1 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l1 + 12; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l7 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l1 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l8 = unpack('V', $__astroCompiler_M, $t63)[1];
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, $l5);
$t64 = $l3 + 20; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = ((unpack('V', $__astroCompiler_M, $t64)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t65 = $l3 + 16; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t66 = ($l4 === 0);
if ($t66) { break 2; }
do {
$t67 = $l1; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ord($__astroCompiler_M[$t67]);
if ($t68) { break 1; }
$t69 = (($l1 + 4) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C6145::f6145(($l3 + 68) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t69)[1]) + 8) & 0xFFFFFFFF);
$t70 = $l3 + 68; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ((unpack('V', $__astroCompiler_M, $t70)[1]) === 4294967294);
if ($t71) { break 1; }
$t72 = $l3 + 76; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l6 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l3 + 88; $t74 = $l6; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 68; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l3 + 80; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
do {
$t78 = ($l6 !== 11);
if ($t78) { break 1; }
$t79 = $l3 + 84; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = C11702::f11702(unpack('V', $__astroCompiler_M, $t79)[1], 1096000, 11);
$l6 = $t80;
C1510::f1510(($l3 + 80) & 0xFFFFFFFF);
$t81 = $l6;
if ($t81) { break 2; }
break 5;
} while (false);
C1510::f1510(($l3 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = $l2 + 352; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l1 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = C1112::f1112($l1, 1096000, 11);
$l4 = $t83;
C1105::f1105(($l3 + 8) & 0xFFFFFFFF, $l1, 0, 0, $l8, $l7);
$t84 = $l3 + 12; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
C2654::f2654($l3, $l1, 0, 0, 64, $l4, 5, unpack('V', $__astroCompiler_M, $t84)[1]);
$t85 = $l3 + 4; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
C2730::f2730($l5, 0, 0, unpack('V', $__astroCompiler_M, $t85)[1]);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
