<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2930 {
public static function f2930($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t0)[1]);
do {
do {
do {
do {
do {
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 16);
if ($t2) { break 1; }
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
$t6 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t6) { break 4; }
$t7 = $l1;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } else { break 2; }
} while (false);
C11753::f11753(1094512, 40, 1099668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 15;
break 3;
} while (false);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = ord($__astroCompiler_M[$t8]);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
break 2;
} while (false);
C2842::f2842($l3, $l1, $l2);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ord($__astroCompiler_M[$t11]);
} while (false);
$t12 = $l0; $t13 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 4; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
