<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4570 {
public static function f4570($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
C3604::f3604($l0);
$l1 = 0;
do {
$t0 = $l0 + 297; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 1;
if ($t1) { break 1; }
$t2 = C4566::f4566($l0);
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
