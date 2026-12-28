<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2042 {
public static function f2042($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C2043::f2043($l0, ($l1 + 8) & 0xFFFFFFFF);
C2044::f2044($l0, $l2, ($l1 + 92) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2045::f2045($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C2046::f2046($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C2047::f2047($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l1 + 68; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l3 === 0);
if ($t8) { break 1; }
C333::f333(($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 2; }
C2047::f2047($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
C2044::f2044($l0, $l2, ($l2 + 28) & 0xFFFFFFFF);
C2048::f2048($l0, ($l2 + 8) & 0xFFFFFFFF);
C2049::f2049($l0);
break 6;
} while (false);
C2043::f2043($l0, ($l2 + 8) & 0xFFFFFFFF);
C2050::f2050($l0, ($l2 + 24) & 0xFFFFFFFF);
$t18 = $l2 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 41; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
C2051::f2051($l0, unpack('V', $__astroCompiler_M, $t18)[1], ((__shru64(73184060880715844, ((((ord($__astroCompiler_M[$t19])) << (4 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF));
break 5;
} while (false);
C2043::f2043($l0, ($l2 + 8) & 0xFFFFFFFF);
C2050::f2050($l0, ($l2 + 24) & 0xFFFFFFFF);
do {
$t20 = $l2 + 32; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l1 === 0);
if ($t21) { break 1; }
C2052::f2052($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t22 = $l2 + 36; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 255);
if ($t23) { break 4; }
C2046::f2046($l0, ($l2 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C2043::f2043($l0, ($l2 + 8) & 0xFFFFFFFF);
C2050::f2050($l0, ($l2 + 24) & 0xFFFFFFFF);
do {
$t24 = $l2 + 32; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l1 === 0);
if ($t25) { break 1; }
C2052::f2052($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t26 = $l2 + 36; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) === 255);
if ($t27) { break 3; }
C2046::f2046($l0, ($l2 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C2053::f2053($l0, $l2);
break 2;
} while (false);
C2049::f2049($l0);
return;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
