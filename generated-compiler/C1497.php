<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1497 {
public static function f1497($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 254);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = (($l2 & 255) === 255);
if ($t5) { break 2; }
$t6 = $l3; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1 + 4; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (($l3 + 4) & 0xFFFFFFFF); $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 255;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l2 = ord($__astroCompiler_M[$t12]);
$t13 = ($l2 === 254);
if ($t13) { break 1; }
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$l3 = ((unpack('V', $__astroCompiler_M, $t14)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = (($l2 & 255) === 255);
if ($t18) { break 2; }
$t19 = $l3; $t20 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = (($l3 + 4) & 0xFFFFFFFF); $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 255;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = $l5; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
return;
} while (false);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t25)[1]); $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
