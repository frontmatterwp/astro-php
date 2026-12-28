<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2240 {
public static function f2240($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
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
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 5; }
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = ((unpack('V', $__astroCompiler_M, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l2 === 0);
if ($t6) { break 6; }
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$l4 = ($l3 + 8) & 0xFFFFFFFF;
do {
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9) { break 1; }
C2380::f2380($l0, $l4);
$l4 = ($l3 + 44) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
C2063::f2063($l0, $l4);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 255);
if ($t12) { break 4; }
C2380::f2380($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
do {
do {
do {
do {
do {
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15 === 0) { break 5; } elseif ($t15 === 1) { break 5; } elseif ($t15 === 2) { break 5; } elseif ($t15 === 3) { break 5; } elseif ($t15 === 4) { break 5; } elseif ($t15 === 5) { break 5; } elseif ($t15 === 6) { break 5; } elseif ($t15 === 7) { break 5; } elseif ($t15 === 8) { break 5; } elseif ($t15 === 9) { break 5; } elseif ($t15 === 10) { break 5; } elseif ($t15 === 11) { break 5; } elseif ($t15 === 12) { break 5; } elseif ($t15 === 13) { break 5; } elseif ($t15 === 14) { break 5; } elseif ($t15 === 15) { break 5; } elseif ($t15 === 16) { break 5; } elseif ($t15 === 17) { break 5; } elseif ($t15 === 18) { break 5; } elseif ($t15 === 19) { break 5; } elseif ($t15 === 20) { break 5; } elseif ($t15 === 21) { break 5; } elseif ($t15 === 22) { break 5; } elseif ($t15 === 23) { break 5; } elseif ($t15 === 24) { break 5; } elseif ($t15 === 25) { break 5; } elseif ($t15 === 26) { break 5; } elseif ($t15 === 27) { break 5; } elseif ($t15 === 28) { break 5; } elseif ($t15 === 29) { break 5; } elseif ($t15 === 30) { break 5; } elseif ($t15 === 31) { break 5; } elseif ($t15 === 32) { break 5; } elseif ($t15 === 33) { break 5; } elseif ($t15 === 34) { break 5; } elseif ($t15 === 35) { break 5; } elseif ($t15 === 36) { break 5; } elseif ($t15 === 37) { break 5; } elseif ($t15 === 38) { break 5; } elseif ($t15 === 39) { break 5; } elseif ($t15 === 40) { break 1; } elseif ($t15 === 41) { break 1; } elseif ($t15 === 42) { break 1; } elseif ($t15 === 43) { break 1; } elseif ($t15 === 44) { break 1; } elseif ($t15 === 45) { break 1; } elseif ($t15 === 46) { break 1; } elseif ($t15 === 47) { break 1; } elseif ($t15 === 48) { break 5; } elseif ($t15 === 49) { break 5; } elseif ($t15 === 50) { break 5; } elseif ($t15 === 51) { break 1; } elseif ($t15 === 52) { break 1; } elseif ($t15 === 53) { break 1; } elseif ($t15 === 54) { break 1; } elseif ($t15 === 55) { break 1; } elseif ($t15 === 56) { break 1; } elseif ($t15 === 57) { break 1; } elseif ($t15 === 58) { break 1; } elseif ($t15 === 59) { break 1; } elseif ($t15 === 60) { break 1; } elseif ($t15 === 61) { break 1; } elseif ($t15 === 62) { break 1; } elseif ($t15 === 63) { break 1; } elseif ($t15 === 64) { break 2; } elseif ($t15 === 65) { break 3; } elseif ($t15 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C2070::f2070($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l1);
return;
} while (false);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C2061::f2061($l0, unpack('V', $__astroCompiler_M, $t17)[1]);
return;
} while (false);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2348::f2348($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
return;
} while (false);
$t19 = C2038::f2038(($l1 + 8) & 0xFFFFFFFF);
C2065::f2065($l0, $t19);
return;
} while (false);
do {
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 31);
if ($t22) { break 1; }
C2239::f2239($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t23 = $l1 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 88);
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l2 === 0);
if ($t25) { break 3; }
C2380::f2380($l0, ($l1 + 8) & 0xFFFFFFFF);
C2380::f2380($l0, ($l1 + 44) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967208) & 0xFFFFFFFF;
$l1 = ($l1 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C2065::f2065($l0, ((unpack('V', $__astroCompiler_M, $t26)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
