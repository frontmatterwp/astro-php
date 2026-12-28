<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8765 {
public static function f8765($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967246) & 0xFFFFFFFF;
$t1 = (($l4 > $l3)) ? 0 : $l4;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C7413::f7413($l0, $l1, $l2);
return;
} while (false);
C10178::f10178($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C10141::f10141($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
