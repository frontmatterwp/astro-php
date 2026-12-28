<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10563 {
public static function f10563($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0.0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
C11753::f11753(1204335, 40, 1216572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 12; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('g', $__astroCompiler_M, $t5)[1];
C7563::f7563(($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('g', $__astroCompiler_M, $t6)[1];
C7564::f7564($l0);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
