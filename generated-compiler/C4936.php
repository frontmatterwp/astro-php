<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4936 {
public static function f4936($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
C4931::f4931($l3, $l1, $l0);
return;
} while (false);
C4933::f4933($l3, $l1, $l0);
return;
} while (false);
C4937::f4937($l3, $l1, $l0);
return;
} while (false);
C4934::f4934($l3, $l1, $l2);
return;
} while (false);
C4935::f4935($l3, $l1, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
