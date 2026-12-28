<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6798 {
public static function f6798($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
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
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 6; } elseif ($t2 === 1) { break 7; } elseif ($t2 === 2) { break 7; } else { break 6; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = C6316::f6316($l3, $l2);
$l2 = $t3;
break 8;
} while (false);
$t4 = C6339::f6339($l3, $l2);
$l2 = $t4;
break 7;
} while (false);
$t5 = C6341::f6341($l3, $l2);
$l2 = $t5;
break 6;
} while (false);
$t6 = C6340::f6340($l3, $l2);
$l2 = $t6;
break 5;
} while (false);
$t7 = C6344::f6344($l3, $l2);
$l2 = $t7;
break 4;
} while (false);
$t8 = C6345::f6345($l3, $l2);
$l2 = $t8;
break 3;
} while (false);
$t9 = C6386::f6386($l3, $l2);
$l2 = $t9;
break 2;
} while (false);
$t10 = C6387::f6387($l3, $l2);
$l2 = $t10;
} while (false);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
