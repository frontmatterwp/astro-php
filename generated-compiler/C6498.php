<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6498 {
public static function f6498($l0, $l1) {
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
$t3 = $l3;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } else { break 1; }
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]) + 12; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) + 12; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)(((ord($__astroCompiler_M[$t5])) === (ord($__astroCompiler_M[$t7]))));
return $s0;
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]) + 8; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]) + 8; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$s0 = (int)(((unpack('P', $__astroCompiler_M, $t9)[1]) === (unpack('P', $__astroCompiler_M, $t11)[1])));
return $s0;
} while (false);
$t12 = C6347::f6347($l0, $l1);
$s0 = $t12;
return $s0;
} while (false);
$t13 = C6349::f6349($l0, $l1);
$s0 = $t13;
return $s0;
} while (false);
$t14 = C6350::f6350($l0, $l1);
$s0 = $t14;
return $s0;
} while (false);
$t15 = C6368::f6368($l0, $l1);
$l2 = $t15;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
