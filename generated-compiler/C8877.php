<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8877 {
public static function f8877($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$l2 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t1 = ((($l0 ^ $l2) & 255) <= ($l2 & 255));
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = ((__ctz32($l0)) + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 5; }
} while (false);
$t3 = C7378::f7378($l1, 1206403, 8);
break 4;
} while (false);
$t4 = C7378::f7378($l1, 1206411, 5);
break 3;
} while (false);
$t5 = C7378::f7378($l1, 1206416, 4);
break 2;
} while (false);
$t6 = C7378::f7378($l1, 1206420, 3);
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
