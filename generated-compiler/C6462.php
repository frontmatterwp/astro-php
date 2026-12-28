<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6462 {
public static function f6462($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t3 = ($l3 + 4294967248) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
do {
do {
$t4 = $l3;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
$t5 = C6357::f6357($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C6376::f6376($l0, $l1);
$s0 = $t6;
return $s0;
} while (false);
$t7 = C6379::f6379($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
$t8 = C6380::f6380($l0, $l1);
$l2 = $t8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
