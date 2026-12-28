<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2060 {
public static function f2060($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C2167::f2167($l0, ($l3 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
C2055::f2055($l0, ($l3 + 8) & 0xFFFFFFFF);
C2360::f2360($l0, ($l3 + 24) & 0xFFFFFFFF);
$t6 = $l3 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2166::f2166($l0, unpack('V', $__astroCompiler_M, $t6)[1], $l1);
break 5;
} while (false);
C2055::f2055($l0, ($l3 + 8) & 0xFFFFFFFF);
C2360::f2360($l0, ($l3 + 24) & 0xFFFFFFFF);
do {
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
C2115::f2115($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t9 = $l3 + 36; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 255);
if ($t10) { break 4; }
C2057::f2057($l0, ($l3 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C2055::f2055($l0, ($l3 + 8) & 0xFFFFFFFF);
C2360::f2360($l0, ($l3 + 24) & 0xFFFFFFFF);
do {
$t11 = $l3 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 1; }
C2115::f2115($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t13 = $l3 + 36; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 255);
if ($t14) { break 3; }
C2057::f2057($l0, ($l3 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C2364::f2364($l0, $l3);
break 2;
} while (false);
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
