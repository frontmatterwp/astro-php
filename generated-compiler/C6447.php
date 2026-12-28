<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6447 {
public static function f6447($l0, $l1) {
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
do {
do {
$t3 = ($l3 + 4294967264) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } elseif ($t3 === 6) { break 7; } elseif ($t3 === 7) { break 8; } elseif ($t3 === 8) { break 9; } else { break 1; }
} while (false);
$t4 = C6346::f6346($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C6361::f6361($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C6359::f6359($l0, $l1);
$s0 = $t6;
return $s0;
} while (false);
$t7 = C6535::f6535($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
$t8 = C6533::f6533($l0, $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = C6521::f6521($l0, $l1);
$s0 = $t9;
return $s0;
} while (false);
$t10 = C6529::f6529($l0, $l1);
$s0 = $t10;
return $s0;
} while (false);
$t11 = C6525::f6525($l0, $l1);
$s0 = $t11;
return $s0;
} while (false);
$t12 = C6537::f6537($l0, $l1);
$l2 = $t12;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
