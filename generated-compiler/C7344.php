<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7344 {
public static function f7344($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$l3 = (($l2 > 5)) ? (($l2 + 4294967291) & 0xFFFFFFFF) : 0;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ($l3 !== ((($l4 < 6)) ? 0 : (($l4 + 4294967291) & 0xFFFFFFFF)));
if ($t2) { break 1; }
$l5 = 1;
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 4; } elseif ($t3 === 2) { break 4; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 1; } else { break 4; }
} while (false);
$t4 = C6113::f6113(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$t5 = ($l4 > 5);
if ($t5) { break 2; }
$t6 = ($l2 !== $l4);
if ($t6) { break 1; }
do {
do {
do {
do {
do {
do {
$t7 = $l2;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 5; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 3; } elseif ($t7 === 4) { break 6; } elseif ($t7 === 5) { break 4; } else { break 1; }
} while (false);
$t8 = C6113::f6113(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t8;
return $s0;
} while (false);
$t9 = $l0 + 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$s0 = (int)(((ord($__astroCompiler_M[$t9])) === (ord($__astroCompiler_M[$t10]))));
return $s0;
} while (false);
$t11 = C6113::f6113(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t11;
return $s0;
} while (false);
$t12 = $l0 + 1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 1; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$s0 = (int)(((ord($__astroCompiler_M[$t12])) === (ord($__astroCompiler_M[$t13]))));
return $s0;
} while (false);
$l5 = 0;
$t14 = C6113::f6113(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t15 = ($t14 === 0);
if ($t15) { break 3; }
$t16 = C6113::f6113(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$s0 = $t16;
return $s0;
} while (false);
$l5 = 0;
$t17 = C6113::f6113(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
$t19 = C6113::f6113(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$s0 = $t19;
return $s0;
} while (false);
$l5 = 0;
} while (false);
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
