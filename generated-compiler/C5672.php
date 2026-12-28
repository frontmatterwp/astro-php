<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5672 {
public static function f5672($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l7 + 8; $t2 = unpack('V', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l7; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
do {
do {
do {
$t6 = C5666::f5666($l0, $l4, $l1, $l2, $l7, $l6);
$l6 = $t6;
$t7 = ($l6 === 0);
if ($t7) { break 1; }
C5667::f5667($l0, $l6, $l5, $l1, $l2);
$t8 = $l0 + 152; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = $l6 ^ 4294967295;
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) <= $l3);
if ($t9) { break 3; }
$t10 = $l0 + 140; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0; $t13 = (unpack('V', $__astroCompiler_M, $t11)[1]) | $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$l8 = ($l0 + 120) & 0xFFFFFFFF;
$t14 = $l0 + 104; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C5755::f5755($l8, $l1, $l2, $l3, $l5, $l4, unpack('V', $__astroCompiler_M, $t14)[1]);
$l6 = $t15;
C5670::f5670($l8, $l4, $l3, $l6);
} while (false);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
C11769::f11769(1149368, 39, 1149512);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
