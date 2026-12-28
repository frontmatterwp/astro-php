<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10117 {
public static function f10117($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$l3 = 1;
do {
do {
$t3 = ($l2 + 4294967291) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 4; }
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('g', $__astroCompiler_M, $t4)[1]) != (unpack('g', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 2; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('g', $__astroCompiler_M, $t7)[1]) != (unpack('g', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 2; }
$l3 = 0;
$t10 = $l0 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('g', $__astroCompiler_M, $t10)[1]) != (unpack('g', $__astroCompiler_M, $t11)[1]));
if ($t12) { break 3; }
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t13)[1]) == (unpack('g', $__astroCompiler_M, $t14)[1])));
return $s0;
} while (false);
$l3 = 0;
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t15)[1]) !== (unpack('V', $__astroCompiler_M, $t16)[1]));
if ($t17) { break 2; }
$t18 = $l0 + 1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 1; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$s0 = (int)(((ord($__astroCompiler_M[$t18])) === (ord($__astroCompiler_M[$t19]))));
return $s0;
} while (false);
$l3 = 0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
