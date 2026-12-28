<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7614 {
public static function f7614($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C9600::f9600(unpack('V', $__astroCompiler_M, $t2)[1]);
C7544::f7544(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C9022::f9022(unpack('V', $__astroCompiler_M, $t3)[1]);
C8035::f8035(($l0 + 4) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C9582::f9582(($l0 + 4) & 0xFFFFFFFF);
C9582::f9582(($l0 + 8) & 0xFFFFFFFF);
return;
} while (false);
C9582::f9582(($l0 + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
