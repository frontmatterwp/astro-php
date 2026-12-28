<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6062 {
public static function f6062($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = (($l1 < $l3)) ? $l1 : $l3;
C6019::f6019(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5, 1154896);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
C6019::f6019(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l5, 1154912);
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l4 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C6006::f6006(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
$l2 = 0;
$t8 = $l4 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$l1 = ($l3 - $l5) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? 0 : $l1;
$l3 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l11 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l1 === 0);
if ($t12) { break 2; }
$l5 = ($l11 + $l3) & 0xFFFFFFFF;
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l5;
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t15 = (($l10 + $l3) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$l12 = ($l5 - $l8) & 0xFFFFFFFF;
$l2 = $l2 & 255;
$t16 = $t14; $t17 = ($l12 - $l2) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l2 = ((int)(($l5 < $l8))) | ((int)(($l12 < $l2)));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t18 = (($l2 & 255) === 0);
if ($t18) { break 1; }
$l3 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l3 === 0);
if ($t19) { break 3; }
$t20 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l7; $t22 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t23 = ($l1 === 0);
if ($t23) { continue 1; }
break;
}
} while (false);
$l3 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l3 === 0);
if ($t24) { break 3; }
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t26 = ($l1 === 0);
if ($t26) { continue 1; }
break;
}
} while (false);
C11769::f11769(1154928, 105, 1154980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
