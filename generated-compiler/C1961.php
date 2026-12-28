<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1961 {
public static function f1961($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } else { break 1; }
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l1 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 5; }
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 76; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 4; }
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
do {
do {
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12 === 0) { break 5; } elseif ($t12 === 1) { break 5; } elseif ($t12 === 2) { break 5; } elseif ($t12 === 3) { break 5; } elseif ($t12 === 4) { break 5; } elseif ($t12 === 5) { break 5; } elseif ($t12 === 6) { break 5; } elseif ($t12 === 7) { break 5; } elseif ($t12 === 8) { break 5; } elseif ($t12 === 9) { break 5; } elseif ($t12 === 10) { break 5; } elseif ($t12 === 11) { break 5; } elseif ($t12 === 12) { break 5; } elseif ($t12 === 13) { break 5; } elseif ($t12 === 14) { break 5; } elseif ($t12 === 15) { break 5; } elseif ($t12 === 16) { break 5; } elseif ($t12 === 17) { break 5; } elseif ($t12 === 18) { break 5; } elseif ($t12 === 19) { break 5; } elseif ($t12 === 20) { break 5; } elseif ($t12 === 21) { break 5; } elseif ($t12 === 22) { break 5; } elseif ($t12 === 23) { break 5; } elseif ($t12 === 24) { break 5; } elseif ($t12 === 25) { break 5; } elseif ($t12 === 26) { break 5; } elseif ($t12 === 27) { break 5; } elseif ($t12 === 28) { break 5; } elseif ($t12 === 29) { break 5; } elseif ($t12 === 30) { break 5; } elseif ($t12 === 31) { break 5; } elseif ($t12 === 32) { break 5; } elseif ($t12 === 33) { break 5; } elseif ($t12 === 34) { break 5; } elseif ($t12 === 35) { break 5; } elseif ($t12 === 36) { break 5; } elseif ($t12 === 37) { break 5; } elseif ($t12 === 38) { break 5; } elseif ($t12 === 39) { break 5; } elseif ($t12 === 40) { break 1; } elseif ($t12 === 41) { break 1; } elseif ($t12 === 42) { break 1; } elseif ($t12 === 43) { break 1; } elseif ($t12 === 44) { break 1; } elseif ($t12 === 45) { break 1; } elseif ($t12 === 46) { break 1; } elseif ($t12 === 47) { break 1; } elseif ($t12 === 48) { break 5; } elseif ($t12 === 49) { break 5; } elseif ($t12 === 50) { break 5; } elseif ($t12 === 51) { break 1; } elseif ($t12 === 52) { break 1; } elseif ($t12 === 53) { break 1; } elseif ($t12 === 54) { break 1; } elseif ($t12 === 55) { break 1; } elseif ($t12 === 56) { break 1; } elseif ($t12 === 57) { break 1; } elseif ($t12 === 58) { break 1; } elseif ($t12 === 59) { break 1; } elseif ($t12 === 60) { break 1; } elseif ($t12 === 61) { break 1; } elseif ($t12 === 62) { break 1; } elseif ($t12 === 63) { break 1; } elseif ($t12 === 64) { break 2; } elseif ($t12 === 65) { break 3; } elseif ($t12 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1885::f1885($l0, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 60) & 0xFFFFFFFF);
break 6;
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2006::f2006($l0, unpack('V', $__astroCompiler_M, $t14)[1]);
break 5;
} while (false);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2019::f2019($l0, unpack('V', $__astroCompiler_M, $t15)[1]);
break 4;
} while (false);
$t16 = C2038::f2038(($l1 + 8) & 0xFFFFFFFF);
C1905::f1905($l0, $t16);
break 3;
} while (false);
do {
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 31);
if ($t19) { break 1; }
C1960::f1960($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 40) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t20 = $l1 + 64; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l1 === 0);
if ($t21) { break 2; }
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1905::f1905($l0, ((unpack('V', $__astroCompiler_M, $t22)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
