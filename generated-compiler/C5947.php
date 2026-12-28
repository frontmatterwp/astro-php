<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5947 {
public static function f5947($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = 1;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l4;
$l7 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$l8 = ($l6 + $l4) & 0xFFFFFFFF;
$t0 = ($l8 >= $l2);
if ($t0) { break 1; }
$l9 = ($l5 + $l4) & 0xFFFFFFFF;
$t1 = ($l9 >= $l2);
if ($t1) { break 2; }
$t2 = (($l1 + $l8) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l10 = ord($__astroCompiler_M[$t2]);
$t3 = (($l1 + $l9) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l9 = ord($__astroCompiler_M[$t3]);
do {
do {
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$l10 = $l10 & 255;
$l9 = $l9 & 255;
$t5 = ($l10 > $l9);
if ($t5) { break 5; }
$t6 = ($l10 < $l9);
if ($t6) { break 2; }
break 6;
} while (false);
$l10 = $l10 & 255;
$l9 = $l9 & 255;
$t7 = ($l10 < $l9);
if ($t7) { break 4; }
$t8 = ($l10 <= $l9);
if ($t8) { break 5; }
} while (false);
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = ($l6 - $l5) & 0xFFFFFFFF;
continue 6;
} while (false);
$t9 = $l0 + 4; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C11779::f11779($l9, $l2, 1154196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = $l6;
continue 4;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l4 === $l7));
$l4 = ($l8) ? 0 : $l4;
$l6 = ((($l8) ? $l7 : 0) + $l6) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
