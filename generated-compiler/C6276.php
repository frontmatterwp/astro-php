<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6276 {
public static function f6276($l0, $l1) {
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
do {
do {
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } else { break 1; }
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C6289::f6289(((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t6;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C6609::f6609(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
$s0 = $t9;
return $s0;
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C6610::f6610(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$s0 = $t12;
return $s0;
} while (false);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C6611::f6611(unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$l2 = $t15;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
