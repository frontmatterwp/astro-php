<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4205 {
public static function f4205($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 2; } else { break 1; }
} while (false);
$t2 = ($l2 !== 39);
if ($t2) { break 2; }
} while (false);
$t3 = C3611::f3611($l0);
$l1 = $t3 & 255;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
