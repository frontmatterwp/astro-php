<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1285 {
public static function f1285($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 36);
$l3 = ((__mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 36)) - $l0) & 0xFFFFFFFF;
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + $l0) & 0xFFFFFFFF;
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = ($l0 === $l5);
if ($t7) { break 1; }
$l6 = ($l0 + 36) & 0xFFFFFFFF;
$t8 = $l1; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (($l0 + 33) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l7 = ord($__astroCompiler_M[$t10]);
$t11 = ($l7 !== 2);
if ($t11) { break 2; }
} while (false);
$s0 = (int)(($l3 === 0));
return $s0;
} while (false);
$t12 = (($l0 + 34) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$l8 = (ord($__astroCompiler_M[$t12]) | (ord($__astroCompiler_M[$t12 + 1]) << 8));
__copy($__astroCompiler_M, $l4, $l0, 33);
$t13 = $l4 + 34; $t14 = $l8; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$t15 = $l4 + 33; $t16 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 4; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l3 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l0 = $l6;
$l4 = ($l4 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
