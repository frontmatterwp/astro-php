<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1843 {
public static function f1843($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C1844::f1844($l0, ($l1 + 8) & 0xFFFFFFFF);
C1845::f1845($l0, ($l1 + 92) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C1846::f1846($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C1847::f1847($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
C1848::f1848($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
C1849::f1849($l0, ($l3 + 8) & 0xFFFFFFFF);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 2; }
C1848::f1848($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = $l4 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l4; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
C1845::f1845($l0, ($l3 + 28) & 0xFFFFFFFF);
C1850::f1850($l0, ($l3 + 8) & 0xFFFFFFFF);
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ($l3 === (unpack('V', $__astroCompiler_M, $t19)[1]));
if ($t20) { break 6; }
$t21 = $l0; $t22 = ($l3 + 4294967292) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 6;
} while (false);
C1844::f1844($l0, ($l3 + 8) & 0xFFFFFFFF);
C1851::f1851($l0, ($l3 + 24) & 0xFFFFFFFF);
$t23 = $l3 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 41; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
C1852::f1852($l0, unpack('V', $__astroCompiler_M, $t23)[1], ((__shru64(73184060880715844, ((((ord($__astroCompiler_M[$t24])) << (4 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF));
break 5;
} while (false);
C1844::f1844($l0, ($l3 + 8) & 0xFFFFFFFF);
C1851::f1851($l0, ($l3 + 24) & 0xFFFFFFFF);
do {
$t25 = $l3 + 32; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l1 === 0);
if ($t26) { break 1; }
C1853::f1853($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) === 255);
if ($t28) { break 4; }
C1847::f1847($l0, ($l3 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C1844::f1844($l0, ($l3 + 8) & 0xFFFFFFFF);
C1851::f1851($l0, ($l3 + 24) & 0xFFFFFFFF);
do {
$t29 = $l3 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l1 === 0);
if ($t30) { break 1; }
C1853::f1853($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t31 = $l3 + 36; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 255);
if ($t32) { break 3; }
C1847::f1847($l0, ($l3 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C1854::f1854($l0, $l3);
break 2;
} while (false);
do {
$t33 = $l0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ($l3 === (unpack('V', $__astroCompiler_M, $t34)[1]));
if ($t35) { break 1; }
$t36 = $l0; $t37 = ($l3 + 4294967292) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
