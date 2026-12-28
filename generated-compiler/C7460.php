<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7460 {
public static function f7460($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 5; } else { break 2; }
} while (false);
$t2 = ($l1 === 0);
if ($t2) { break 5; }
} while (false);
$t3 = $l0; $t4 = 2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$t10 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('V', $__astroCompiler_M, $t10)[1];
C11393::f11393(($l4 + 12) & 0xFFFFFFFF);
$l1 = ($l4 + 16) & 0xFFFFFFFF;
C7380::f7380($l1, 1216003, 64);
C11394::f11394(($l4 + 84) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$t11 = $l4 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== 4294967294);
if ($t12) { break 3; }
$t13 = $l4 + 88; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$t14 = $l4; $t15 = (ord($__astroCompiler_M[$t13]) | (ord($__astroCompiler_M[$t13 + 1]) << 8)); if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
C11813::f11813(1212436, 43, $l4, 1212480, 1216068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1211136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1198422, 113, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l4 + 92; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 8; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 84; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
C7461::f7461($l1);
C7461::f7461(($l4 + 28) & 0xFFFFFFFF);
C7461::f7461(($l4 + 40) & 0xFFFFFFFF);
C7461::f7461(($l4 + 56) & 0xFFFFFFFF);
C7461::f7461(($l4 + 68) & 0xFFFFFFFF);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 8; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l2; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l0; $t29 = 3; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11769::f11769(1198380, 85, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
