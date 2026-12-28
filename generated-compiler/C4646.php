<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4646 {
public static function f4646($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l7 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
$t1 = ($l7 + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 7; } elseif ($t1 === 1) { break 12; } elseif ($t1 === 2) { break 12; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 12; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 12; } elseif ($t1 === 8) { break 12; } elseif ($t1 === 9) { break 5; } elseif ($t1 === 10) { break 8; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 12; } elseif ($t1 === 13) { break 12; } elseif ($t1 === 14) { break 12; } elseif ($t1 === 15) { break 12; } elseif ($t1 === 16) { break 12; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 10; } else { break 2; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 11; }
break 10;
} while (false);
$t5 = ($l7 !== 11);
if ($t5) { break 10; }
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
break 9;
} while (false);
$t8 = $l5 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 3;
} while (false);
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l7 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l7 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l5 === 0);
if ($t14) { break 6; }
C4647::f4647($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l5 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l7 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = ((unpack('V', $__astroCompiler_M, $t16)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t17 = $l7 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l5 === 0);
if ($t18) { break 5; }
C4646::f4646($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l5 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l7 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = ((unpack('V', $__astroCompiler_M, $t20)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t21 = $l7 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l7 = unpack('V', $__astroCompiler_M, $t21)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t22 = ($l5 === 0);
if ($t22) { break 4; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = $l5 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l7 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = ((unpack('V', $__astroCompiler_M, $t24)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t25 = $l7 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t26 = ($l5 === 0);
if ($t26) { break 3; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4645::f4645($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
