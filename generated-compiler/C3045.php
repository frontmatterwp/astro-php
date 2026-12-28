<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3045 {
public static function f3045($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 1; } else { break 5; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C3047::f3047($l0, $l1, $l2, $l3, $l4);
break 3;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l6 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 24; $t7 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 16; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 8; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 28; $t13 = ($l7 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = C552::f552(($l5 + 8) & 0xFFFFFFFF);
$l1 = $t14;
$t15 = ($l1 === 0);
if ($t15) { break 2; }
C3045::f3045($l0, $l1, $l2, $l3, $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l6 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$l1 = ($l6 + 8) & 0xFFFFFFFF;
$t17 = $l6;
if ($t17) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
