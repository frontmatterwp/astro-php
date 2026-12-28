<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9179 {
public static function f9179($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l1 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = (($l1 > 351)) ? (($l1 + 4294966945) & 0xFFFFFFFF) : 0;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
C9181::f9181(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C8978::f8978($l0);
return;
} while (false);
C9375::f9375(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C9179::f9179(unpack('V', $__astroCompiler_M, $t2)[1]);
C9638::f9638(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
