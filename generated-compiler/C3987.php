<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3987 {
public static function f3987($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l0 + 32; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
$t2 = $l0 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 >= $l4);
if ($t4) { break 1; }
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l4 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + $l3) & 0xFFFFFFFF;
$l6 = ($l1 & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l5 === 0);
if ($t6) { break 2; }
$t7 = $l3 + 8; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 13; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l0 + 24; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$t13 = $l0 + 28; $t14 = 0; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
