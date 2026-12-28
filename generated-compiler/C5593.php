<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5593 {
public static function f5593($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C5438::f5438($l0, $l2);
return;
} while (false);
C5511::f5511($l0, $l2);
return;
} while (false);
C5509::f5509($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
