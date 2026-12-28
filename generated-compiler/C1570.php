<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1570 {
public static function f1570($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 308; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C1554::f1554($l2, 276, $l1);
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C1557::f1557($l0, $l3, $l2);
} while (false);
$t7 = $l2 + 340; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); $t9 = 277; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C1595::f1595($l0, unpack('V', $__astroCompiler_M, $t10)[1], $l2);
$t11 = $l2 + 340; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]); $t13 = 278; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1596::f1596($l0, unpack('V', $__astroCompiler_M, $t14)[1], $l2);
$t15 = $l2 + 308; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 340; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 340; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 4294967288) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
C11809::f11809(1095744);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
