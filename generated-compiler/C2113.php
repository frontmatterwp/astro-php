<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2113 {
public static function f2113($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l2 + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === $l3);
if ($t2) { break 2; }
$l4 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l2 === 0);
if ($t8) { break 2; }
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C2105::f2105($l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2105::f2105($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
$l2 = $l4;
continue 5;
} while (false);
C2359::f2359($l0, ($l5 + 8) & 0xFFFFFFFF);
$l2 = $l4;
$t11 = $l5 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { continue 4; }
C2105::f2105($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $l4;
continue 4;
} while (false);
do {
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
C2106::f2106($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t15 = $l5 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
C2108::f2108($l0, $l2);
} while (false);
$t17 = $l5 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C2107::f2107($l0, unpack('V', $__astroCompiler_M, $t17)[1]);
$l2 = $l4;
$t18 = $l5 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l1 === 0);
if ($t19) { continue 3; }
C2105::f2105($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $l4;
continue 3;
} while (false);
do {
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l2 === 0);
if ($t21) { break 1; }
C2106::f2106($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C2107::f2107($l0, unpack('V', $__astroCompiler_M, $t22)[1]);
$l2 = $l4;
$t23 = $l5 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { continue 2; }
C2105::f2105($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $l4;
continue 2;
} while (false);
C2363::f2363($l0, $l5);
$l2 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
