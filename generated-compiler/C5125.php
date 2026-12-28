<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5125 {
public static function f5125($l0, $l1) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 96; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 92; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C638::f638(($l2 + 16) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l7 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$l10 = 0;
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l11 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l12 = unpack('V', $__astroCompiler_M, $t6)[1];
$l13 = $l5;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l7 === 0);
if ($t7) { break 2; }
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$t8 = $l13 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + $l10) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l14 = unpack('V', $__astroCompiler_M, $t9)[1];
$l7 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($l14 + $l7) & 0xFFFFFFFF;
$l13 = $l14;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l7 === 0);
if ($t10) { break 2; }
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$t11 = $l13 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + $l10) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = ($l4) ? (((__mul32($l3, 6)) + 24) & 0xFFFFFFFF) : 13;
$l17 = ($l12) ? (((__mul32($l11, 6)) + 17) & 0xFFFFFFFF) : 0;
$t12 = $l1 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l18 = unpack('V', $__astroCompiler_M, $t12)[1];
$l19 = 22;
do {
do {
do {
do {
$t13 = $l1 + 32; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l20 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l20;
if ($t14) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = $l18;
$l21 = $l20;
$l13 = 0;
$l22 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l23 = unpack('V', $__astroCompiler_M, $t15)[1];
$l22 = $l22 | ((int)(($l23 !== 0)));
$t16 = (($l7 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l13 = ((($l23) ? (unpack('V', $__astroCompiler_M, $t16)[1]) : 4) + $l13) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l21 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t17 = $l21;
if ($t17) { continue 1; }
break;
}
$l10 = ($l13 + $l10) & 0xFFFFFFFF;
$l21 = 1;
$l7 = 0;
$t18 = $l22 & 1;
if ($t18) { break 2; }
} while (false);
$l21 = 0;
break 2;
} while (false);
$l19 = 42;
$l7 = $l20;
} while (false);
$l10 = ((((((((((((((($l6 - ((int)(($l6 !== 0)))) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF) + (($l9 - ((int)(($l9 !== 0)))) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF) + (($l7 - ((int)(($l7 !== 0)))) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (((((($l9 + $l6) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (__mul32($l10, 6))) & 0xFFFFFFFF;
do {
$t19 = $l1 + 60; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l22 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l22 === 4294967295);
if ($t20) { break 1; }
$t21 = $l1 + 68; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l10 = ((($l10 + (__mul32((unpack('V', $__astroCompiler_M, $t21)[1]), 10))) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
} while (false);
$t22 = C5131::f5131($l1);
$l7 = $t22;
C638::f638(($l2 + 8) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF);
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l23 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l13 = unpack('V', $__astroCompiler_M, $t24)[1];
C5132::f5132(($l2 + 28) & 0xFFFFFFFF, ((((($l10 + $l7) & 0xFFFFFFFF) + (($l13) ? (($l23 + 13) & 0xFFFFFFFF) : 0)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142860, 13);
do {
$t25 = ($l4 === 0);
if ($t25) { break 1; }
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142873, 7);
C5096::f5096(($l4 + 8) & 0xFFFFFFFF, $l3, ($l2 + 28) & 0xFFFFFFFF);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142880, 1);
} while (false);
do {
$t26 = ($l12 === 0);
if ($t26) { break 1; }
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142881, 13);
C5096::f5096($l12, $l11, ($l2 + 28) & 0xFFFFFFFF);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142880, 1);
} while (false);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142894, 9);
C5072::f5072(($l2 + 28) & 0xFFFFFFFF, $l5, $l8);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142903, 13);
C5072::f5072(($l2 + 28) & 0xFFFFFFFF, $l14, $l15);
do {
$t27 = ($l21 === 0);
if ($t27) { break 1; }
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142916, 20);
$t28 = ($l20 === 0);
if ($t28) { break 1; }
$l10 = ((($l20 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t29 = $l18; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l7 === 0);
if ($t30) { break 1; }
$t31 = (($l18 + 4) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C5096::f5096(($l7 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t31)[1], ($l2 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C5201::f5201(($l2 + 28) & 0xFFFFFFFF, 1142536, 4);
} while (false);
$t32 = ($l10 === 0);
if ($t32) { break 2; }
$l18 = ($l18 + 8) & 0xFFFFFFFF;
C5074::f5074(($l2 + 28) & 0xFFFFFFFF, 44);
$l10 = ($l10 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t33 = ($l22 === 4294967295);
if ($t33) { break 1; }
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142936, 25);
$t34 = $l1 + 68; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l7 === 0);
if ($t35) { break 1; }
$t36 = $l1 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('V', $__astroCompiler_M, $t36)[1];
$l7 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t37 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C11801::f11801($l2, unpack('V', $__astroCompiler_M, $t37)[1], ($l2 + 54) & 0xFFFFFFFF, 10);
$t38 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C5071::f5071(($l2 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
$t40 = $l2 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 48; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C5201::f5201(($l2 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
C5094::f5094(($l2 + 40) & 0xFFFFFFFF);
$t42 = ($l7 === 0);
if ($t42) { break 2; }
$l10 = ($l10 + 4) & 0xFFFFFFFF;
C5074::f5074(($l2 + 28) & 0xFFFFFFFF, 44);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142961, 14);
C5133::f5133($l1, ($l2 + 28) & 0xFFFFFFFF);
do {
$t43 = ($l13 === 0);
if ($t43) { break 1; }
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142975, 13);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, $l13, $l23);
} while (false);
C5124::f5124(($l2 + 28) & 0xFFFFFFFF, 1142988, 2);
$t44 = $l2 + 36; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('V', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
