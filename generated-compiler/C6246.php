<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6246 {
public static function f6246($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = ($l0 + 4) & 0xFFFFFFFF;
$l4 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C6242::f6242($l3, $l4, $l2);
break 3;
} while (false);
C6248::f6248($l3, $l4, $l2);
break 2;
} while (false);
C6264::f6264($l3, $l4, $l2);
} while (false);
$t2 = $l0; $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
