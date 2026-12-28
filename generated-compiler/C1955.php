<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1955 {
public static function f1955($l0, $l1) {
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
do {
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9) { break 1; }
$t10 = (($l1 + 4) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2039::f2039($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l3 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 5; }
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 255);
if ($t15) { break 1; }
C2039::f2039($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t16 = $l1 + 76; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l1 === 0);
if ($t17) { break 4; }
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
do {
do {
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ord($__astroCompiler_M[$t19]);
if ($t20 === 0) { break 5; } elseif ($t20 === 1) { break 5; } elseif ($t20 === 2) { break 5; } elseif ($t20 === 3) { break 5; } elseif ($t20 === 4) { break 5; } elseif ($t20 === 5) { break 5; } elseif ($t20 === 6) { break 5; } elseif ($t20 === 7) { break 5; } elseif ($t20 === 8) { break 5; } elseif ($t20 === 9) { break 5; } elseif ($t20 === 10) { break 5; } elseif ($t20 === 11) { break 5; } elseif ($t20 === 12) { break 5; } elseif ($t20 === 13) { break 5; } elseif ($t20 === 14) { break 5; } elseif ($t20 === 15) { break 5; } elseif ($t20 === 16) { break 5; } elseif ($t20 === 17) { break 5; } elseif ($t20 === 18) { break 5; } elseif ($t20 === 19) { break 5; } elseif ($t20 === 20) { break 5; } elseif ($t20 === 21) { break 5; } elseif ($t20 === 22) { break 5; } elseif ($t20 === 23) { break 5; } elseif ($t20 === 24) { break 5; } elseif ($t20 === 25) { break 5; } elseif ($t20 === 26) { break 5; } elseif ($t20 === 27) { break 5; } elseif ($t20 === 28) { break 5; } elseif ($t20 === 29) { break 5; } elseif ($t20 === 30) { break 5; } elseif ($t20 === 31) { break 5; } elseif ($t20 === 32) { break 5; } elseif ($t20 === 33) { break 5; } elseif ($t20 === 34) { break 5; } elseif ($t20 === 35) { break 5; } elseif ($t20 === 36) { break 5; } elseif ($t20 === 37) { break 5; } elseif ($t20 === 38) { break 5; } elseif ($t20 === 39) { break 5; } elseif ($t20 === 40) { break 1; } elseif ($t20 === 41) { break 1; } elseif ($t20 === 42) { break 1; } elseif ($t20 === 43) { break 1; } elseif ($t20 === 44) { break 1; } elseif ($t20 === 45) { break 1; } elseif ($t20 === 46) { break 1; } elseif ($t20 === 47) { break 1; } elseif ($t20 === 48) { break 5; } elseif ($t20 === 49) { break 5; } elseif ($t20 === 50) { break 5; } elseif ($t20 === 51) { break 1; } elseif ($t20 === 52) { break 1; } elseif ($t20 === 53) { break 1; } elseif ($t20 === 54) { break 1; } elseif ($t20 === 55) { break 1; } elseif ($t20 === 56) { break 1; } elseif ($t20 === 57) { break 1; } elseif ($t20 === 58) { break 1; } elseif ($t20 === 59) { break 1; } elseif ($t20 === 60) { break 1; } elseif ($t20 === 61) { break 1; } elseif ($t20 === 62) { break 1; } elseif ($t20 === 63) { break 1; } elseif ($t20 === 64) { break 2; } elseif ($t20 === 65) { break 3; } elseif ($t20 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C1852::f1852($l0, unpack('V', $__astroCompiler_M, $t21)[1], 4);
break 6;
} while (false);
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1843::f1843($l0, unpack('V', $__astroCompiler_M, $t22)[1]);
break 5;
} while (false);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C2017::f2017($l0, unpack('V', $__astroCompiler_M, $t23)[1]);
break 4;
} while (false);
$t24 = C2038::f2038(($l1 + 8) & 0xFFFFFFFF);
C1847::f1847($l0, $t24);
break 3;
} while (false);
do {
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) === 31);
if ($t27) { break 1; }
C1954::f1954($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 40) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t28 = $l2 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t28)[1]), 88);
$t29 = $l2 + 40; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l4 === 0);
if ($t30) { break 2; }
C2039::f2039($l0, ($l1 + 8) & 0xFFFFFFFF);
C2039::f2039($l0, ($l1 + 44) & 0xFFFFFFFF);
$l4 = ($l4 + 4294967208) & 0xFFFFFFFF;
$l1 = ($l1 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l3 + 64; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l1 === 0);
if ($t32) { break 2; }
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C1847::f1847($l0, ((unpack('V', $__astroCompiler_M, $t33)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
