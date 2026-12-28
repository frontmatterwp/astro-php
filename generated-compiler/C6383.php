<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6383 {
public static function f6383($l0, $l1, $l2) {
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
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 7; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 2; } elseif ($t1 === 16) { break 3; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 7; } elseif ($t2 === 1) { break 8; } elseif ($t2 === 2) { break 8; } else { break 7; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = C6309::f6309($l3, $l2);
$l2 = $t3;
break 9;
} while (false);
$t4 = C6316::f6316($l3, $l2);
$l2 = $t4;
break 8;
} while (false);
$t5 = C6339::f6339($l3, $l2);
$l2 = $t5;
break 7;
} while (false);
$t6 = C6341::f6341($l3, $l2);
$l2 = $t6;
break 6;
} while (false);
$t7 = C6340::f6340($l3, $l2);
$l2 = $t7;
break 5;
} while (false);
$t8 = C6344::f6344($l3, $l2);
$l2 = $t8;
break 4;
} while (false);
$t9 = C6345::f6345($l3, $l2);
$l2 = $t9;
break 3;
} while (false);
$t10 = C6386::f6386($l3, $l2);
$l2 = $t10;
break 2;
} while (false);
$t11 = C6387::f6387($l3, $l2);
$l2 = $t11;
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
