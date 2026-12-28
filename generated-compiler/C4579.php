<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4579 {
public static function f4579($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
$t3 = (($l2 & 255) === 0);
if ($t3) { break 5; }
break 7;
} while (false);
$t4 = (($l2 & 255) !== 1);
if ($t4) { break 6; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C4582::f4582(((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t7;
return $s0;
} while (false);
$l3 = 0;
$t8 = (($l2 & 255) !== 2);
if ($t8) { break 4; }
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = C3647::f3647(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 4; }
$t13 = C3647::f3647(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$s0 = $t13;
return $s0;
} while (false);
$t14 = (($l2 & 255) !== 3);
if ($t14) { break 4; }
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C4583::f4583(unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
$s0 = $t17;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 4));
return $s0;
} while (false);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C3647::f3647(((unpack('V', $__astroCompiler_M, $t18)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF);
$l3 = $t20;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
