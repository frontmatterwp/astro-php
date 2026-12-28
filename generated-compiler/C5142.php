<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5142 {
public static function f5142($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = __sub64($l1, $l2);
$l4 = $l3 << (1 & 63);
$l3 = (($l3 < 0)) ? (__sub64(1, $l4)) : $l4;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l3 & 0xFFFFFFFF);
$l3 = __shru64($l3, 5);
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = $l0 + 8; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = ($l1 & 31) + 1143136; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (($l5 + $l2) & 0xFFFFFFFF); $t7 = ord($__astroCompiler_M[$t5]); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l2 = $l6;
$l3 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l0 + 8; $t9 = ($l2 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 1143104; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (($l5 + $l2) & 0xFFFFFFFF); $t12 = ord($__astroCompiler_M[$t10]); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
