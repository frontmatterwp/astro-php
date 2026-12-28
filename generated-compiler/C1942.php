<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1942 {
public static function f1942($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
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
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = ((unpack('V', $__astroCompiler_M, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l4 === 0);
if ($t7) { break 2; }
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
C1824::f1824($l0, ((unpack('V', $__astroCompiler_M, $t8)[1]) + ((ord($__astroCompiler_M[$t9])) ? 8 : 44)) & 0xFFFFFFFF);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l3 + 56; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 5; }
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 76; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 4; }
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
do {
do {
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17 === 0) { break 5; } elseif ($t17 === 1) { break 5; } elseif ($t17 === 2) { break 5; } elseif ($t17 === 3) { break 5; } elseif ($t17 === 4) { break 5; } elseif ($t17 === 5) { break 5; } elseif ($t17 === 6) { break 5; } elseif ($t17 === 7) { break 5; } elseif ($t17 === 8) { break 5; } elseif ($t17 === 9) { break 5; } elseif ($t17 === 10) { break 5; } elseif ($t17 === 11) { break 5; } elseif ($t17 === 12) { break 5; } elseif ($t17 === 13) { break 5; } elseif ($t17 === 14) { break 5; } elseif ($t17 === 15) { break 5; } elseif ($t17 === 16) { break 5; } elseif ($t17 === 17) { break 5; } elseif ($t17 === 18) { break 5; } elseif ($t17 === 19) { break 5; } elseif ($t17 === 20) { break 5; } elseif ($t17 === 21) { break 5; } elseif ($t17 === 22) { break 5; } elseif ($t17 === 23) { break 5; } elseif ($t17 === 24) { break 5; } elseif ($t17 === 25) { break 5; } elseif ($t17 === 26) { break 5; } elseif ($t17 === 27) { break 5; } elseif ($t17 === 28) { break 5; } elseif ($t17 === 29) { break 5; } elseif ($t17 === 30) { break 5; } elseif ($t17 === 31) { break 5; } elseif ($t17 === 32) { break 5; } elseif ($t17 === 33) { break 5; } elseif ($t17 === 34) { break 5; } elseif ($t17 === 35) { break 5; } elseif ($t17 === 36) { break 5; } elseif ($t17 === 37) { break 5; } elseif ($t17 === 38) { break 5; } elseif ($t17 === 39) { break 5; } elseif ($t17 === 40) { break 1; } elseif ($t17 === 41) { break 1; } elseif ($t17 === 42) { break 1; } elseif ($t17 === 43) { break 1; } elseif ($t17 === 44) { break 1; } elseif ($t17 === 45) { break 1; } elseif ($t17 === 46) { break 1; } elseif ($t17 === 47) { break 1; } elseif ($t17 === 48) { break 5; } elseif ($t17 === 49) { break 5; } elseif ($t17 === 50) { break 5; } elseif ($t17 === 51) { break 1; } elseif ($t17 === 52) { break 1; } elseif ($t17 === 53) { break 1; } elseif ($t17 === 54) { break 1; } elseif ($t17 === 55) { break 1; } elseif ($t17 === 56) { break 1; } elseif ($t17 === 57) { break 1; } elseif ($t17 === 58) { break 1; } elseif ($t17 === 59) { break 1; } elseif ($t17 === 60) { break 1; } elseif ($t17 === 61) { break 1; } elseif ($t17 === 62) { break 1; } elseif ($t17 === 63) { break 1; } elseif ($t17 === 64) { break 2; } elseif ($t17 === 65) { break 3; } elseif ($t17 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1830::f1830($l0, unpack('V', $__astroCompiler_M, $t18)[1], $l1);
break 6;
} while (false);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C1822::f1822($l0, unpack('V', $__astroCompiler_M, $t19)[1]);
break 5;
} while (false);
$t20 = $l1 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C2015::f2015($l0, unpack('V', $__astroCompiler_M, $t20)[1]);
break 4;
} while (false);
$t21 = C2038::f2038(($l1 + 8) & 0xFFFFFFFF);
C1826::f1826($l0, $t21);
break 3;
} while (false);
do {
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 31);
if ($t24) { break 1; }
C1941::f1941($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 40) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t25 = $l1 + 64; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l1 === 0);
if ($t26) { break 2; }
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C1826::f1826($l0, ((unpack('V', $__astroCompiler_M, $t27)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
