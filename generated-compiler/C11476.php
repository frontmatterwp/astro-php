<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11476 {
public static function f11476($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3376::f3376($l1, $l2, $l3, $l4, 1232240);
do {
$t0 = ($l5 > $l2);
if ($t0) { break 1; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l2 === $l5);
if ($t1) { break 2; }
$l4 = ($l1 + $l5) & 0xFFFFFFFF;
$t2 = $l4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l4;
$l4 = ord($__astroCompiler_M[$t2]);
$t4 = $t3; $t5 = (((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l4; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
return;
} while (false);
C11770::f11770($l5, $l2, $l2, 1232256);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
