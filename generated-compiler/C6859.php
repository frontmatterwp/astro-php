<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6859 {
public static function f6859($l0, $l1) {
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
do {
do {
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } else { break 1; }
} while (false);
$t4 = ($l3 + 4294967248) & 0xFFFFFFFF;
if ($t4 === 0) { break 5; } elseif ($t4 === 1) { break 6; } elseif ($t4 === 2) { break 6; } else { break 5; }
} while (false);
$t5 = C6351::f6351($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C6374::f6374($l0, $l1);
$s0 = $t6;
return $s0;
} while (false);
$t7 = C6376::f6376($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
$t8 = C6375::f6375($l0, $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = C6379::f6379($l0, $l1);
$s0 = $t9;
return $s0;
} while (false);
$t10 = C6380::f6380($l0, $l1);
$l2 = $t10;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
