<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1833 {
public static function f1833($l0, $l1) {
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
C1834::f1834($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C1835::f1835($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C1836::f1836($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
C1837::f1837($l0, ($l3 + 8) & 0xFFFFFFFF);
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
C333::f333(($l3 + 8) & 0xFFFFFFFF);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 2; }
C1837::f1837($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
C1838::f1838($l0, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
C1834::f1834($l0, ($l4 + 8) & 0xFFFFFFFF);
C1839::f1839($l0, ($l4 + 24) & 0xFFFFFFFF);
$t18 = $l4 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1840::f1840($l0, unpack('V', $__astroCompiler_M, $t18)[1], $l3);
break 5;
} while (false);
C1834::f1834($l0, ($l4 + 8) & 0xFFFFFFFF);
C1839::f1839($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 1; }
C1841::f1841($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t21 = $l4 + 36; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 255);
if ($t22) { break 4; }
C1836::f1836($l0, ($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C1834::f1834($l0, ($l4 + 8) & 0xFFFFFFFF);
C1839::f1839($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t23 = $l4 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 1; }
C1841::f1841($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l4 + 36; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 255);
if ($t26) { break 3; }
C1836::f1836($l0, ($l4 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C1842::f1842($l0, $l4);
break 2;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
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
