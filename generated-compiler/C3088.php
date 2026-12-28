<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3088 {
public static function f3088($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
$t1 = $l0 + 1; $t2 = 0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
break 6;
} while (false);
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = ($l5 + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 2; }
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
} while (false);
$l5 = (int)((($l5 & 255) === 43));
$l1 = ($l1 + $l5) & 0xFFFFFFFF;
do {
$l2 = ($l2 - $l5) & 0xFFFFFFFF;
$t6 = ($l2 < 9);
if ($t6) { break 1; }
$l5 = 0;
$l7 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l2 === 0);
if ($t7) { break 5; }
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
C812::f812(($l4 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t8]), $l3);
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$l8 = __mul64($l5, $l7);
$t10 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
if ($t10) { break 2; }
$t11 = (($l6 & 1) === 0);
if ($t11) { break 4; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t12 = $l4 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$l5 = ($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = ($l5 >= $l6);
if ($t13) { continue 1; }
break;
}
$t14 = $l0 + 1; $t15 = 2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
break 5;
} while (false);
$l2 = 1;
$t16 = (($l6 & 1) === 0);
if ($t16) { break 2; }
$t17 = $l0 + 1; $t18 = 2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
break 5;
} while (false);
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l2 === 0);
if ($t19) { break 3; }
$t20 = $l1; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
C812::f812($l4, ord($__astroCompiler_M[$t20]), $l3);
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) !== 1);
if ($t22) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t23 = $l4 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + (__mul32($l5, $l3))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
$t24 = $l0 + 1; $t25 = 1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
break 3;
} while (false);
$t26 = $l0 + 4; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l2 = 0;
break 2;
} while (false);
$l2 = 1;
} while (false);
$t28 = $l0; $t29 = $l2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
