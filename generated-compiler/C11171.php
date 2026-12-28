<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11171 {
public static function f11171($l0, $l1) {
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
C10034::f10034($l0, $l2);
return;
} while (false);
C10028::f10028($l0, $l2);
return;
} while (false);
C10030::f10030($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
