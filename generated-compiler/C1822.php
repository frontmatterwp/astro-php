<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1822 {
public static function f1822($l0, $l1) {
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
C1823::f1823($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C1824::f1824($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
C1825::f1825($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 56; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 255);
if ($t5) { break 1; }
C1826::f1826($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t6 = $l1 + 64; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
C1827::f1827($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t8)[1]), 24);
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t10 = ($l4 === 0);
if ($t10) { break 1; }
C333::f333(($l3 + 8) & 0xFFFFFFFF);
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l5 === 0);
if ($t12) { break 2; }
C1827::f1827($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = $l1 + 84; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t16 = ($l5 === 0);
if ($t16) { break 1; }
$t17 = $l3 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
do {
do {
do {
do {
$t18 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ord($__astroCompiler_M[$t18]);
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 4; } elseif ($t19 === 4) { break 5; } else { break 1; }
} while (false);
C1828::f1828($l0, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
C1823::f1823($l0, ($l4 + 8) & 0xFFFFFFFF);
C1829::f1829($l0, ($l4 + 24) & 0xFFFFFFFF);
$t20 = $l4 + 32; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C1830::f1830($l0, unpack('V', $__astroCompiler_M, $t20)[1], $l3);
break 5;
} while (false);
C1823::f1823($l0, ($l4 + 8) & 0xFFFFFFFF);
C1829::f1829($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t21 = $l4 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 1; }
C1831::f1831($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t23 = $l4 + 36; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 255);
if ($t24) { break 4; }
C1826::f1826($l0, ($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C1823::f1823($l0, ($l4 + 8) & 0xFFFFFFFF);
C1829::f1829($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t25 = $l4 + 32; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l1 === 0);
if ($t26) { break 1; }
C1831::f1831($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t27 = $l4 + 36; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) === 255);
if ($t28) { break 3; }
C1826::f1826($l0, ($l4 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C1832::f1832($l0, $l4);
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
