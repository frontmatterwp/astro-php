<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3654 {
public static function f3654($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ($l1 + 4294967255) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
$t2 = ($l1 === 10);
if ($t2) { break 4; }
$t3 = ($l1 === 87);
if ($t3) { break 3; }
} while (false);
$t4 = C4570::f4570($l0);
$t5 = ($t4 === 0);
if ($t5) { break 4; }
break 5;
} while (false);
C3604::f3604($l0);
$t6 = C4569::f4569($l0);
$t7 = ($t6 === 0);
if ($t7) { break 3; }
break 4;
} while (false);
C3604::f3604($l0);
$t8 = C4566::f4566($l0);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
C3604::f3604($l0);
$t10 = $l0 + 296; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 17);
if ($t11) { break 2; }
} while (false);
C3511::f3511($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
