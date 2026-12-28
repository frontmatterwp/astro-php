<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1954 {
public static function f1954($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 9; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
C1952::f1952($l0, ($l3 + 8) & 0xFFFFFFFF);
break 9;
} while (false);
C1852::f1852($l0, $l3, 4);
break 8;
} while (false);
C1843::f1843($l0, $l3);
break 7;
} while (false);
C1845::f1845($l0, ($l3 + 52) & 0xFFFFFFFF);
do {
$t3 = $l3 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C1846::f1846($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C1853::f1853($l0, ($l3 + 40) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ($l1 === (unpack('V', $__astroCompiler_M, $t6)[1]));
if ($t7) { break 6; }
$t8 = $l0; $t9 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 6;
} while (false);
C2017::f2017($l0, $l3);
break 5;
} while (false);
C1845::f1845($l0, ($l3 + 64) & 0xFFFFFFFF);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t10)[1]), 28);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t12 = ($l3 === 0);
if ($t12) { break 1; }
do {
$t13 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 3);
if ($t14) { break 1; }
$t15 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C1999::f1999($l0, unpack('V', $__astroCompiler_M, $t15)[1]);
} while (false);
$t16 = $l1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 255);
if ($t17) { break 2; }
C1847::f1847($l0, $l1);
break 2;
} while (false);
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ($l1 === (unpack('V', $__astroCompiler_M, $t19)[1]));
if ($t20) { break 6; }
$t21 = $l0; $t22 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 6;
} while (false);
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t23 = $l3 + 36; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24 === 0) { break 5; } elseif ($t24 === 1) { break 1; } elseif ($t24 === 2) { break 2; } else { break 5; }
} while (false);
$t25 = $l3 + 40; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C1993::f1993($l0, unpack('V', $__astroCompiler_M, $t25)[1]);
break 4;
} while (false);
$t26 = $l3 + 40; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C1849::f1849($l0, ((unpack('V', $__astroCompiler_M, $t26)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C1845::f1845($l0, ($l3 + 64) & 0xFFFFFFFF);
C1898::f1898($l0, ($l3 + 16) & 0xFFFFFFFF);
$t27 = $l0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l0 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ($l1 === (unpack('V', $__astroCompiler_M, $t28)[1]));
if ($t29) { break 2; }
$t30 = $l0; $t31 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C2018::f2018($l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
