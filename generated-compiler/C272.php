<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C272 {
public static function f272($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$l2 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t3 = (($l2 > $l1)) ? 0 : $l2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 4; } elseif ($t3 === 2) { break 2; } else { break 4; }
} while (false);
C304::f304(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C305::f305(($l0 + 8) & 0xFFFFFFFF);
return;
} while (false);
C276::f276($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
