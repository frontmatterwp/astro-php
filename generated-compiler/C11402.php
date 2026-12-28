<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11402 {
public static function f11402($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$l2 = 4;
do {
do {
$l3 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t2 = (($l3 > $l1)) ? 0 : $l3;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 2; } else { break 3; }
} while (false);
do {
do {
$l1 = (($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 9;
$t3 = $l1;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 3; } elseif ($t3 === 4) { break 3; } elseif ($t3 === 5) { break 3; } elseif ($t3 === 6) { break 4; } elseif ($t3 === 7) { break 4; } elseif ($t3 === 8) { break 4; } elseif ($t3 === 9) { break 2; } else { break 1; }
} while (false);
$t4 = ($l1 > 27);
if ($t4) { break 3; }
$t5 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 205520896) === 0);
if ($t5) { break 3; }
break 2;
} while (false);
$l2 = 8;
} while (false);
C305::f305(($l0 + $l2) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
