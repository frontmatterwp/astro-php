<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3315 {
public static function f3315($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 === 30);
if ($t1) { break 1; }
$t2 = ($l4 === 19);
if ($t2) { break 2; }
$t3 = ($l4 !== 13);
if ($t3) { break 4; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
C3449::f3449(($l3 + 24) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l4 === $l6);
if ($t7) { break 5; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t8 = $l4; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l0 = (ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8));
$t9 = ($l0 === 128);
if ($t9) { break 5; }
$t10 = ($l0 !== 113);
if ($t10) { continue 1; }
break;
}
$t11 = (($l4 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]) + 65; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 1);
if ($t13) { break 4; }
$t14 = $l2 + 352; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l2 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1154::f1154(($l3 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], ord($__astroCompiler_M[$t16]), unpack('V', $__astroCompiler_M, $t17)[1]);
C1414::f1414(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, ($l3 + 96) & 0xFFFFFFFF, $l2);
$t18 = $l2 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C2772::f2772($l3, unpack('V', $__astroCompiler_M, $t18)[1], 0, 0, 0, 15, unpack('V', $__astroCompiler_M, $t19)[1]);
$t20 = $l3 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$l0 = 30;
break 3;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 1);
if ($t23) { break 3; }
C3449::f3449(($l3 + 72) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t24 = $l3 + 76; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 72; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l0 = unpack('V', $__astroCompiler_M, $t25)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t26 = ($l4 === $l0);
if ($t26) { break 5; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t27 = $l4; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$t28 = (((ord($__astroCompiler_M[$t27]) | (ord($__astroCompiler_M[$t27 + 1]) << 8))) !== 113);
if ($t28) { continue 1; }
break;
}
$t29 = (($l4 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (unpack('V', $__astroCompiler_M, $t29)[1]) + 66; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t30])) !== 1);
if ($t31) { break 3; }
$t32 = $l6 + 8; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 255);
if ($t33) { break 3; }
$t34 = $l2 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
C2616::f2616(($l3 + 64) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $l4);
$t35 = $l3 + 64; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 68; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C1154::f1154(($l3 + 80) & 0xFFFFFFFF, $l4, ord($__astroCompiler_M[$t35]), unpack('V', $__astroCompiler_M, $t36)[1]);
C1414::f1414(($l3 + 56) & 0xFFFFFFFF, 2, 0, 0, ($l3 + 80) & 0xFFFFFFFF, $l2);
$t37 = $l2 + 352; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 60; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C1154::f1154(($l3 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t37)[1], 15, unpack('V', $__astroCompiler_M, $t38)[1]);
C1414::f1414(($l3 + 48) & 0xFFFFFFFF, 1, 0, 0, ($l3 + 96) & 0xFFFFFFFF, $l2);
$t39 = $l2 + 352; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l3 + 52; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C2772::f2772(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t39)[1], 0, 0, 1, 15, unpack('V', $__astroCompiler_M, $t40)[1]);
$t41 = $l3 + 44; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l4 = unpack('V', $__astroCompiler_M, $t41)[1];
$l0 = 30;
break 2;
} while (false);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 66; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) === 0);
if ($t44) { break 2; }
$t45 = $l4 + 65; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t45])) !== 1);
if ($t46) { break 2; }
C2995::f2995(($l3 + 32) & 0xFFFFFFFF, $l0, $l4, $l2);
$l0 = 15;
$t47 = $l3 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
} while (false);
$t48 = $l1; $t49 = $l0; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l1 + 4; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1099608);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
