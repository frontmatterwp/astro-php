<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5946 {
public static function f5946($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = ($l2 - $l4) & 0xFFFFFFFF;
$l7 = (($l4 > $l6)) ? $l4 : $l6;
$l8 = 1;
do {
do {
$t0 = ((($l4 << (1 & 31)) & 0xFFFFFFFF) >= $l2);
if ($t0) { break 1; }
C5944::f5944(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l4, 1154164);
do {
$t1 = $l5 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 > $l4);
if ($t2) { break 1; }
$t3 = $l5 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 < $l4);
if ($t4) { break 2; }
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C799::f799(($l5 + 8) & 0xFFFFFFFF, ($l3 - $l4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], $l3, 1154212);
$t7 = $l5 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) !== $l4);
if ($t8) { break 2; }
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t10 = ($l4 > 3);
if ($t10) { break 1; }
$l8 = 1;
do {
$t11 = ($l4 <= 1);
if ($t11) { break 1; }
$t12 = $l6; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$t13 = $l2; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$t14 = (((ord($__astroCompiler_M[$t12]) | (ord($__astroCompiler_M[$t12 + 1]) << 8))) !== ((ord($__astroCompiler_M[$t13]) | (ord($__astroCompiler_M[$t13 + 1]) << 8))));
if ($t14) { break 6; }
$l4 = ($l4 + 4294967294) & 0xFFFFFFFF;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
} while (false);
$t15 = $l4;
if ($t15) { break 3; }
$l8 = 0;
break 6;
} while (false);
$t16 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== (unpack('V', $__astroCompiler_M, $t17)[1]));
if ($t18) { break 4; }
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l6; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l2; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l8 = (int)(((ord($__astroCompiler_M[$t19])) !== (ord($__astroCompiler_M[$t20]))));
$l3 = ($l8) ? $l7 : $l3;
break 3;
} while (false);
C11770::f11770(0, $l3, $l4, 1154180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l7;
} while (false);
$t21 = $l0 + 4; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
