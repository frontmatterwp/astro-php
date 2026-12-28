<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9639 {
public static function f9639($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 6;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } else { break 1; }
} while (false);
C9610::f9610($l0);
return;
} while (false);
C9362::f9362(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C8980::f8980(($l0 + 4) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C9284::f9284(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
