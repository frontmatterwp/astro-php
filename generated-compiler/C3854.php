<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3854 {
public static function f3854($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = C3776::f3776($l0);
$l1 = 119;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = ord($__astroCompiler_M[$t4]);
$t5 = ($l2 === 61);
if ($t5) { break 1; }
$t6 = ($l2 !== 124);
if ($t6) { break 2; }
$t7 = C3776::f3776($l0);
$l1 = 120;
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l2 === (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 2; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 61);
if ($t12) { break 2; }
$t13 = $l0 + 56; $t14 = ($l2 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$s0 = 121;
return $s0;
} while (false);
$t15 = C3776::f3776($l0);
$l1 = 122;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
