<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6694 {
public static function f6694($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l3 = 1;
do {
do {
do {
do {
do {
$t3 = $l2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } else { break 1; }
} while (false);
$t4 = C6347::f6347($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C6351::f6351($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C6542::f6542($l0, $l1);
$s0 = $t6;
return $s0;
} while (false);
$t7 = C6544::f6544($l0, $l1);
$l3 = $t7;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
