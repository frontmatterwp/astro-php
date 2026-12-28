<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1893 {
public static function f1893($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l1 + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === $l3);
if ($t2) { break 2; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C5931::f5931($l2, ($l5 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$t9 = $l6 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C1884::f1884($l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C1884::f1884($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
$l1 = $l4;
continue 5;
} while (false);
C2024::f2024($l0, ($l5 + 8) & 0xFFFFFFFF);
$l1 = $l4;
$t11 = $l5 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l6 === 0);
if ($t12) { continue 4; }
C1884::f1884($l0, ($l6 + 8) & 0xFFFFFFFF);
$l1 = $l4;
continue 4;
} while (false);
do {
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 1; }
C1886::f1886($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t15 = $l5 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l1 === 0);
if ($t16) { break 1; }
C1888::f1888($l0, $l1);
} while (false);
$t17 = $l5 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1887::f1887($l0, unpack('V', $__astroCompiler_M, $t17)[1]);
$l1 = $l4;
$t18 = $l5 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l6 === 0);
if ($t19) { continue 3; }
C1884::f1884($l0, ($l6 + 8) & 0xFFFFFFFF);
$l1 = $l4;
continue 3;
} while (false);
C1885::f1885($l0, ($l5 + 24) & 0xFFFFFFFF);
$l1 = $l4;
continue 2;
} while (false);
C1885::f1885($l0, ($l5 + 36) & 0xFFFFFFFF);
$l1 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
