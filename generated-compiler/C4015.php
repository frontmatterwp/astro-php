<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4015 {
public static function f4015($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('P', $__astroCompiler_M, $t0)[1];
$l0 = (($l2 & 0xFFFFFFFF)) & 255;
$t1 = ($l0 + 4294967164) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = ($l0 === 0);
if ($t2) { break 2; }
} while (false);
$l1 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
