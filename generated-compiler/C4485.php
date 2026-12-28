<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4485 {
public static function f4485($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 !== $l2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
do {
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = ord($__astroCompiler_M[$t3]);
$t4 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 1; }
} while (false);
$t5 = ($l3 === 60);
if ($t5) { break 5; }
} while (false);
$t6 = $l0 + 221; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 3; }
$t8 = $l0 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$l5 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t9 = ($l4 >= $l5);
if ($t9) { break 1; }
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = ($l6 === $l2);
if ($t10) { break 6; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = $l6; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (ord($__astroCompiler_M[$t11])) + 1134528; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l3 === 32);
if ($t14) { break 3; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t15 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = (ord($__astroCompiler_M[$t15])) + 1134528; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l3 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t18 = $l0 + 56; $t19 = ($l5 + $l3) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$s0 = 167;
return $s0;
} while (false);
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l0 + 56; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$t22 = $l0 + 221; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23) { break 2; }
$t24 = C3776::f3776($l0);
$s0 = 132;
return $s0;
} while (false);
$t25 = $l0 + 221; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 1; }
$t27 = C3776::f3776($l0);
$s0 = 109;
return $s0;
} while (false);
$t28 = C4536::f4536($l0);
$s0 = $t28;
return $s0;
} while (false);
do {
$t29 = C3866::f3866(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t29;
$t30 = (($l3 & 1) === 0);
if ($t30) { break 1; }
$l3 = $l3 >> (16 & 31);
$t31 = ((((($l3 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t31) { break 1; }
do {
$l3 = (($l3 & 255) + 4294967263) & 0xFFFFFFFF;
$t32 = ($l3 > 29);
if ($t32) { break 1; }
$t33 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 536887297;
if ($t33) { break 2; }
} while (false);
$t34 = C4537::f4537($l0);
$s0 = 167;
return $s0;
} while (false);
$t35 = C3776::f3776($l0);
return 107;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
