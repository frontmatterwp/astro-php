<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11175 {
public static function f11175($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C10050::f10050($l0, $l2);
return;
} while (false);
C10041::f10041($l0, $l2);
return;
} while (false);
C10043::f10043($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
