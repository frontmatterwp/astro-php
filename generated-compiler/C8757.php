<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8757 {
public static function f8757($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = 3;
$l4 = 1209848;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 4; } else { break 2; }
} while (false);
$t2 = $l2 + 228; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$l4 = ($l3) ? 1209945 : 1209936;
$l3 = ($l3) ? 5 : 9;
break 4;
} while (false);
C11753::f11753(1204335, 40, 1209908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1209862;
$l3 = 6;
break 2;
} while (false);
$l4 = 1209924;
$l3 = 12;
} while (false);
C8874::f8874($l0, $l2, $l4, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
