<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9156 {
public static function f9156($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C10148::f10148($l0, ($l1 + 1) & 0xFFFFFFFF, $l2);
return;
} while (false);
C9016::f9016($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C9149::f9149($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
