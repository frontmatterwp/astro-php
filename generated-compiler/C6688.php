<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6688 {
public static function f6688($l0, $l1) {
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
$t3 = $l3;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } elseif ($t3 === 6) { break 7; } elseif ($t3 === 7) { break 8; } else { break 1; }
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C6148::f6148(((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t6;
return $s0;
} while (false);
$t7 = C6372::f6372($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
$t8 = C6373::f6373($l0, $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = C6546::f6546($l0, $l1);
$s0 = $t9;
return $s0;
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C6287::f6287(((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t12;
return $s0;
} while (false);
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C6270::f6270(((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t14)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t15;
return $s0;
} while (false);
$t16 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C6148::f6148(((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t17)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t18;
return $s0;
} while (false);
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C6148::f6148(((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
$l2 = $t21;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
