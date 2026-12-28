<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11425 {
public static function f11425($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 4;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = (($l2 > 1)) ? (($l2 + 4294967294) & 0xFFFFFFFF) : 9;
$t1 = $l2;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 2; } else { break 1; }
} while (false);
$t2 = ($l2 > 27);
if ($t2) { break 3; }
$t3 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 205520896) === 0);
if ($t3) { break 3; }
break 2;
} while (false);
$l1 = 8;
} while (false);
C11428::f11428(($l0 + $l1) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
