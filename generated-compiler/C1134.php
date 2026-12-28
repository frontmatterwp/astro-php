<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1134 {
public static function f1134($l0, $l1, $l2) {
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
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === $l5);
if ($t2) { break 2; }
$l6 = ($l4 + 36) & 0xFFFFFFFF;
$t3 = $l1 + 4; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = (($l4 + 33) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = ($l7 === 2);
if ($t6) { break 2; }
$t7 = (($l4 + 34) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$l8 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8));
__copy($__astroCompiler_M, ($l3 + 12) & 0xFFFFFFFF, $l4, 33);
do {
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l4 !== (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
C1385::f1385($l0, $l1);
} while (false);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + (__mul32($l4, 36))) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l9, ($l3 + 12) & 0xFFFFFFFF, 33);
$t12 = $l9 + 34; $t13 = $l8; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255);
$t14 = $l9 + 33; $t15 = $l7; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = ($l4 + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l4 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1386::f1386($l1);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
